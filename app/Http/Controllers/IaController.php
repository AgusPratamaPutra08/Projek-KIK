<?php

namespace App\Http\Controllers;

use App\Models\IaModels;
use Illuminate\Http\Request;

class IaController extends Controller
{
    public function index(Request $request)
    {
        $query = IaModels::query();

        // Handle search functionality
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('judul', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('id', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('deskripsi', 'LIKE', '%' . $searchTerm . '%');
            });
        }

        // Paginate with 6 profiles per page and append search parameters
        $data = $query->paginate(6)->appends($request->query());

        // Limit the maximum number of pages to 60
        if ($data->lastPage() > 60) {
            $currentPage = $request->input('page', 1);
            if ($currentPage > 60) {
                abort(404); // Page not found if page > 60
            }
        }

        return view('list.ialist', compact('data'));
    }

    public function show($id)
    {
        $item = IaModels::findOrFail($id);
        return view('kik.ia', compact('item'));
    }

    public function list()
    {
        $ias = IaModels::latest()->paginate(12);
        return view('list.ialist', compact('ias'));
    }
}