<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\PigModels;

class PigController extends Controller
{
    public function index(Request $request)
    {
        // Start with base query using PigModels
        $query = PigModels::query();
        
        // Handle search functionality
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('judul', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('deskripsi', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('id', 'LIKE', '%' . $searchTerm . '%');
                  
                // Add more searchable fields if they exist in your PigModels
                // Check your database table structure and add relevant fields:
                // ->orWhere('nama_pig', 'LIKE', '%' . $searchTerm . '%')
                // ->orWhere('komunitas_asal', 'LIKE', '%' . $searchTerm . '%')
                // ->orWhere('status', 'LIKE', '%' . $searchTerm . '%')
            });
        }
        
        // Paginate with 6 profiles per page
        $data = $query->paginate(6);
        
        // Append search parameters to pagination links
        if ($request->has('search')) {
            $data->appends(['search' => $request->search]);
        }
        
        // Limit the maximum number of pages to 60
        if ($data->lastPage() > 60) {
            $currentPage = $request->input('page', 1);
            if ($currentPage > 60) {
                abort(404); // Page not found if page > 60
            }
        }
        
        return view('list.piglist', compact('data'));
    }

    public function show($id)
    {
        $item = PigModels::findOrFail($id);
        return view('kik.pig', compact('item'));
    }
}