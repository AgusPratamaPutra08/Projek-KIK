<?php
namespace App\Http\Controllers;
use App\Models\PtModels;
use Illuminate\Http\Request;

class PtController extends Controller
{
    public function index(Request $request)
    {
        // Start with base query
        $query = PtModels::query();
        
        // Handle search functionality
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('judul', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('nama_pt', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('komunitas_asal', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('deskripsi', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('id', 'LIKE', '%' . $searchTerm . '%');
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
        
        return view('list.ptlist', compact('data'));
    }
    
    public function show($id)
    {
        $item = PtModels::findOrFail($id);
        return view('kik.pt', compact('item'));
    }

    public function list()
    {
        $pts = PtModels::latest()->paginate(12);
        return view('list.ptlist', compact('pts'));
    }
}