<?php

namespace App\Http\Controllers;

use App\Models\IndikasiGeografis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class IndikasiGeografisController extends Controller
{
    public function index(Request $request)
    {
        $query = IndikasiGeografis::query();
        
        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'LIKE', "%{$search}%")
                  ->orWhere('no_indikasi_geografis', 'LIKE', "%{$search}%")
                  ->orWhere('nama_pemilik', 'LIKE', "%{$search}%")
                  ->orWhere('karakteristik', 'LIKE', "%{$search}%")
                  ->orWhere('daerah_asal', 'LIKE', "%{$search}%");
            });
        }
        
        $data = $query->orderBy('id', 'desc')->paginate(12);
        return view('list.iglist', compact('data'));
    }

    public function show($id)
    {
        // Find the IndikasiGeografis by ID
        $indikasiGeografis = IndikasiGeografis::find($id);
        
        // Check if data exists
        if (!$indikasiGeografis) {
            abort(404, 'Indikasi Geografis tidak ditemukan');
        }
        
        return view('kik.ig', ['item' => $indikasiGeografis]);
    }

    public function create()
    {
        return view('indikasi-geografis.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_indikasi_geografis' => 'required|string|max:100',
            'tgl_pemberian' => 'nullable|date',
            'status' => 'required|in:ditarik kembali,ditolak,dibatalkan,didaftar,dalam proses',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'karakteristik' => 'required|string',
            'lingkungan' => 'required|string',
            'batas_wilayah' => 'required|string',
            'nama_pemilik' => 'required|string|max:255',
            'daerah_asal' => 'required|string|max:255',
        ]);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img/indikasi-geografis'), $filename);
            $validated['logo'] = $filename;
        }

        IndikasiGeografis::create($validated);

        return redirect()
            ->route('admin.indikasi-geografis.index')
            ->with('success', 'Data Indikasi Geografis berhasil ditambahkan');
    }

    public function edit(IndikasiGeografis $indikasiGeografis)
    {
        return view('indikasi-geografis.edit', compact('indikasiGeografis'));
    }

    public function update(Request $request, IndikasiGeografis $indikasiGeografis)
    {
        $validated = $request->validate([
            'no_indikasi_geografis' => 'required|string|max:100',
            'tgl_pemberian' => 'nullable|date',
            'status' => 'required|in:ditarik kembali,ditolak,dibatalkan,didaftar,dalam proses',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'karakteristik' => 'required|string',
            'lingkungan' => 'required|string',
            'batas_wilayah' => 'required|string',
            'nama_pemilik' => 'required|string|max:255',
            'daerah_asal' => 'required|string|max:255',
        ]);

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($indikasiGeografis->logo && file_exists(public_path('img/indikasi-geografis/' . $indikasiGeografis->logo))) {
                unlink(public_path('img/indikasi-geografis/' . $indikasiGeografis->logo));
            }
            
            $file = $request->file('logo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img/indikasi-geografis'), $filename);
            $validated['logo'] = $filename;
        }

        $indikasiGeografis->update($validated);

        return redirect()
            ->route('admin.indikasi-geografis.index')
            ->with('success', 'Data Indikasi Geografis berhasil diperbarui');
    }

    public function destroy(IndikasiGeografis $indikasiGeografis)
    {
        // Delete logo if exists
        if ($indikasiGeografis->logo && file_exists(public_path('img/indikasi-geografis/' . $indikasiGeografis->logo))) {
            unlink(public_path('img/indikasi-geografis/' . $indikasiGeografis->logo));
        }

        $indikasiGeografis->delete();

        return redirect()
            ->route('admin.indikasi-geografis.index')
            ->with('success', 'Data Indikasi Geografis berhasil dihapus');
    }

    public function template()
    {
        $filename = 'template_indikasi_geografis.xlsx';
        $path = storage_path('app/templates/' . $filename);
        
        if (!file_exists($path)) {
            abort(404, 'Template file not found');
        }
        
        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
} 