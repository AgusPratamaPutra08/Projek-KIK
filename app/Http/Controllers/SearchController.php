<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EbtModels;
use App\Models\IaModels;
use App\Models\PtModels;
use App\Models\Sdg;
use App\Models\PigModels;
use App\Models\IndikasiGeografis;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->get('q'));
        $category = $request->get('category');
        $page = $request->get('page', 1);
        $perPage = 12; // Results per page
        
        // Validate input
        if (empty($query) || strlen($query) < 2) {
            return view('search.results', [
                'results' => collect(),
                'query' => $query,
                'category' => $category,
                'totalResults' => 0,
                'searchTime' => 0,
                'currentPage' => 1,
                'totalPages' => 0,
                'message' => $query ? 'Kata kunci pencarian minimal 2 karakter.' : 'Silakan masukkan kata kunci pencarian.'
            ]);
        }
        
        $startTime = microtime(true);
        $results = collect();
        
        try {
            if ($category) {
                $results = $this->searchByCategory($category, $query);
            } else {
                // Search all categories with weighted scoring
                $ebt = $this->searchInModel(EbtModels::class, $query, 'ebt');
                $pt = $this->searchInModel(PtModels::class, $query, 'pt');
                $ig = $this->searchInModel(IndikasiGeografis::class, $query, 'ig');
                $sdg = $this->searchInModel(Sdg::class, $query, 'sdg');
                $pig = $this->searchInModel(PigModels::class, $query, 'pig');
                $ia = $this->searchInModel(IaModels::class, $query, 'ia');
                
                $results = $ebt->concat($pt)->concat($ig)->concat($sdg)->concat($pig)->concat($ia);
            }
            
            // Sort by relevance score (highest first)
            $results = $results->sortByDesc('relevance_score');
            
            // Calculate totals
            $totalResults = $results->count();
            $totalPages = ceil($totalResults / $perPage);
            
            // Paginate results
            $offset = ($page - 1) * $perPage;
            $paginatedResults = $results->slice($offset, $perPage);
            
            $searchTime = round((microtime(true) - $startTime), 3);
            
        } catch (\Exception $e) {
            \Log::error('Search Error: ' . $e->getMessage());
            
            return view('search.results', [
                'results' => collect(),
                'query' => $query,
                'category' => $category,
                'totalResults' => 0,
                'searchTime' => 0,
                'currentPage' => 1,
                'totalPages' => 0,
                'error' => 'Terjadi kesalahan saat melakukan pencarian. Silakan coba lagi.'
            ]);
        }
        
        return view('search.results', [
            'results' => $paginatedResults,
            'query' => $query,
            'category' => $category,
            'totalResults' => $totalResults,
            'searchTime' => $searchTime,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'perPage' => $perPage
        ]);
    }
    
    private function searchByCategory($category, $query)
    {
        switch ($category) {
            case 'ebt':
                return $this->searchInModel(EbtModels::class, $query, 'ebt');
            case 'pt':
                return $this->searchInModel(PtModels::class, $query, 'pt');
            case 'ig':
                return $this->searchInModel(IndikasiGeografis::class, $query, 'ig');
            case 'sdg':
                return $this->searchInModel(Sdg::class, $query, 'sdg');
            case 'pig':
                return $this->searchInModel(PigModels::class, $query, 'pig');
            case 'ia':
                return $this->searchInModel(IaModels::class, $query, 'ia');
            default:
                return collect();
        }
    }
    
    private function searchInModel($modelClass, $query, $categoryType)
    {
        try {
            $model = new $modelClass;
            $tableName = $model->getTable();
            $columns = Schema::getColumnListing($tableName);
            
            // Prepare search terms (support multiple words and phrases)
            $searchTerms = $this->prepareSearchTerms($query);
            
            // Define searchable columns with weights (higher weight = more important)
            $searchableColumns = [
                'judul' => 10,       // Title has highest weight
                'nama' => 10,
                'name' => 10,
                'title' => 10,
                'deskripsi' => 5,    // Description has medium weight
                'description' => 5,
                'keterangan' => 3,   // Other fields have lower weight
                'alamat' => 2,
                'lokasi' => 2,
                'tempat' => 2
            ];
            
            // Build the query
            $queryBuilder = $modelClass::query();
            
            // Add search conditions with scoring
            $this->addSearchConditions($queryBuilder, $searchableColumns, $columns, $searchTerms);
            
            $results = $queryBuilder->get();
            
            // Calculate relevance scores and add metadata
            return $results->map(function($item) use ($categoryType, $searchTerms, $searchableColumns, $columns) {
                $item->category_type = $categoryType;
                $item->category_name = $this->getCategoryName($categoryType);
                $item->relevance_score = $this->calculateRelevanceScore($item, $searchTerms, $searchableColumns, $columns);
                $item->snippet = $this->generateSnippet($item, $searchTerms, $columns);
                $item->view_url = $this->getViewUrl($categoryType, $item->id);
                return $item;
            });
            
        } catch (\Exception $e) {
            \Log::error("Error searching in {$modelClass}: " . $e->getMessage());
            return collect();
        }
    }
    
    private function prepareSearchTerms($query)
    {
        // Remove special characters and normalize
        $query = preg_replace('/[^\p{L}\p{N}\s\-\_]/u', ' ', $query);
        
        // Split into terms and remove empty ones
        $terms = array_filter(array_map('trim', explode(' ', $query)));
        
        // Generate variations (original, lowercase, without diacritics)
        $variations = [];
        foreach ($terms as $term) {
            $variations[] = $term;
            $variations[] = Str::lower($term);
            // Add stemming if needed for Indonesian language
        }
        
        return array_unique($variations);
    }
    
    private function addSearchConditions($queryBuilder, $searchableColumns, $tableColumns, $searchTerms)
    {
        $queryBuilder->where(function($q) use ($searchableColumns, $tableColumns, $searchTerms) {
            $hasCondition = false;
            
            foreach ($searchableColumns as $column => $weight) {
                if (in_array($column, $tableColumns)) {
                    foreach ($searchTerms as $term) {
                        if (!$hasCondition) {
                            $q->where($column, 'like', "%{$term}%");
                            $hasCondition = true;
                        } else {
                            $q->orWhere($column, 'like', "%{$term}%");
                        }
                    }
                }
            }
        });
    }
    
    private function calculateRelevanceScore($item, $searchTerms, $searchableColumns, $tableColumns)
    {
        $score = 0;
        
        foreach ($searchableColumns as $column => $weight) {
            if (in_array($column, $tableColumns) && isset($item->$column)) {
                $fieldContent = Str::lower($item->$column);
                
                foreach ($searchTerms as $term) {
                    $termLower = Str::lower($term);
                    
                    // Exact match bonus
                    if ($fieldContent === $termLower) {
                        $score += $weight * 10;
                    }
                    // Starts with bonus
                    elseif (Str::startsWith($fieldContent, $termLower)) {
                        $score += $weight * 5;
                    }
                    // Contains match
                    elseif (Str::contains($fieldContent, $termLower)) {
                        $score += $weight * 2;
                        
                        // Word boundary bonus
                        if (preg_match('/\b' . preg_quote($termLower, '/') . '\b/', $fieldContent)) {
                            $score += $weight;
                        }
                    }
                }
            }
        }
        
        return $score;
    }
    
    private function generateSnippet($item, $searchTerms, $tableColumns)
    {
        $snippetFields = ['deskripsi', 'description', 'keterangan'];
        $snippet = '';
        
        foreach ($snippetFields as $field) {
            if (in_array($field, $tableColumns) && isset($item->$field) && !empty($item->$field)) {
                $content = $item->$field;
                
                // Find the best snippet around search terms
                foreach ($searchTerms as $term) {
                    $pos = stripos($content, $term);
                    if ($pos !== false) {
                        $start = max(0, $pos - 100);
                        $snippet = substr($content, $start, 200);
                        break;
                    }
                }
                
                if (!empty($snippet)) {
                    break;
                }
            }
        }
        
        // Fallback to description or first available text field
        if (empty($snippet)) {
            foreach ($snippetFields as $field) {
                if (in_array($field, $tableColumns) && isset($item->$field)) {
                    $snippet = Str::limit($item->$field, 150);
                    break;
                }
            }
        }
        
        // Highlight search terms in snippet
        foreach ($searchTerms as $term) {
            $snippet = preg_replace(
                '/(' . preg_quote($term, '/') . ')/i',
                '<mark>$1</mark>',
                $snippet
            );
        }
        
        return $snippet ?: 'Tidak ada deskripsi tersedia.';
    }
    
    private function getCategoryName($categoryType)
    {
        $names = [
            'ebt' => 'Ekspresi Budaya Tradisional',
            'pt' => 'Pengetahuan Tradisional',
            'ig' => 'Indikasi Geografis',
            'sdg' => 'Sumber Daya Genetik',
            'pig' => 'Potensi Indikasi Geografis',
            'ia' => 'Indikasi Asal'                                                                                              
        ];
        
        return $names[$categoryType] ?? 'Kategori Tidak Dikenal';
    }
    
    private function getViewUrl($categoryType, $id)
    {
        $routes = [
            'ebt' => 'ebt.show',
            'pt' => 'pt.show',
            'ig' => 'ig.show',
            'sdg' => 'sdg.show',
            'pig' => 'pig.show',
            'ia' => 'ia.show'
        ];
        
        $routeName = $routes[$categoryType] ?? 'home';
        
        try {
            return route($routeName, $id);
        } catch (\Exception $e) {
            return url("/detail/{$categoryType}/{$id}");
        }
    }
    
    // Auto-suggest API endpoint
    public function suggest(Request $request)
    {
        $query = trim($request->get('q'));
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        $suggestions = collect();
        
        try {
            // Get suggestions from all models
            $ebtSuggestions = $this->getSuggestionsFromModel(EbtModels::class, $query, 3);
            $ptSuggestions = $this->getSuggestionsFromModel(PtModels::class, $query, 3);
            $igSuggestions = $this->getSuggestionsFromModel(IndikasiGeografis::class, $query, 3);
            $sdgSuggestions = $this->getSuggestionsFromModel(Sdg::class, $query, 3);
            $pigSuggestions = $this->getSuggestionsFromModel(PigModels::class, $query, 3);
            $iaSuggestions = $this->getSuggestionsFromModel(IaModels::class, $query, 3);
            
            $suggestions = $ebtSuggestions->concat($ptSuggestions)->concat($igSuggestions)
                                         ->concat($sdgSuggestions)->concat($pigSuggestions)->concat($iaSuggestions);
            
            // Remove duplicates and limit to 10
            $suggestions = $suggestions->unique('text')->take(10);
            
        } catch (\Exception $e) {
            \Log::error('Suggestion Error: ' . $e->getMessage());
        }
        
        return response()->json($suggestions->values());
    }
    
    private function getSuggestionsFromModel($modelClass, $query, $limit)
    {
        try {
            $model = new $modelClass;
            $columns = Schema::getColumnListing($model->getTable());
            $titleColumns = ['judul', 'nama', 'name', 'title'];
            
            $suggestions = collect();
            
            foreach ($titleColumns as $column) {
                if (in_array($column, $columns)) {
                    $results = $modelClass::where($column, 'like', "%{$query}%")
                        ->take($limit)
                        ->pluck($column);
                    
                    foreach ($results as $result) {
                        $suggestions->push([
                            'text' => $result,
                            'type' => 'suggestion'
                        ]);
                    }
                }
            }
            
            return $suggestions->take($limit);
            
        } catch (\Exception $e) {
            return collect();
        }
    }
}