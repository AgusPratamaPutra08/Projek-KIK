<?php
namespace App\Http\Controllers;
use App\Models\Sdg;
use Illuminate\Http\Request;

class SdgController extends Controller
{
    public function index(Request $request)
    {
        // Start with base query
        $query = Sdg::query();
        
        // Handle search functionality
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('judul', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('deskripsi', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('id', 'LIKE', '%' . $searchTerm . '%');
                  
                // Add more searchable fields if they exist in your Sdg model
                // Check your database table structure and add relevant fields:
                // ->orWhere('nama_sdg', 'LIKE', '%' . $searchTerm . '%')
                // ->orWhere('komunitas_asal', 'LIKE', '%' . $searchTerm . '%')
                // ->orWhere('status', 'LIKE', '%' . $searchTerm . '%')
                // ->orWhere('isi', 'LIKE', '%' . $searchTerm . '%')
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
        
        return view('list.sdglist', compact('data'));
    }
    
    public function show($id)
    {
        $item = Sdg::findOrFail($id);
        return view('kik.sdg', compact('item'));
    }

    public function list()
    {
        $sdgs = Sdg::latest()->paginate(12);
        return view('list.sdglist', compact('sdgs'));
    }
}