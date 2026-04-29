<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::orderBy('tanggal_berita', 'desc')->paginate(10);
        return view('admin.berita-index', compact('beritas'));
    }

    public function create()
    {
        return view('admin.berita-form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_berita' => 'required|date|before_or_equal:today',
            'gambar' => 'required|file|mimes:jpeg,jpg,png,gif,mp4,mov,avi,webm,mkv|max:1024000',
            'deskripsi' => 'required|string|max:255',
            'isi' => 'required|string',
            'link_resource' => 'nullable|string|max:255',
        ], [
            'tanggal_berita.before_or_equal' => 'Tanggal berita tidak boleh melebihi hari ini.',
        ]);

        // Upload gambar/video
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        Berita::create($validated);
        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita-form', compact('berita'));
    }

    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);
        $validated = $request->validate([
            'tanggal_berita' => 'required|date|before_or_equal:today',
            'gambar' => 'nullable|file|mimes:jpeg,jpg,png,gif,mp4,mov,avi,webm,mkv|max:1024000',
            'deskripsi' => 'required|string|max:255',
            'isi' => 'required|string',
            'link_resource' => 'nullable|string|max:255',
        ], [
            'tanggal_berita.before_or_equal' => 'Tanggal berita tidak boleh melebihi hari ini.',
        ]);

        // Upload gambar baru jika ada
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
        } else {
            unset($validated['gambar']);
        }

        $berita->update($validated);
        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diupdate.');
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
            Storage::disk('public')->delete($berita->gambar);
        }
        $berita->delete();
        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus.');
    }
}
