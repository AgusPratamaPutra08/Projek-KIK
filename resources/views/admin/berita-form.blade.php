@extends('admin.layouts.app')

@section('title', isset($berita) ? 'Edit Berita' : 'Tambah Berita')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">{{ isset($berita) ? 'Edit Berita' : 'Tambah Berita' }}</h2>
    <form method="POST" action="{{ isset($berita) ? route('admin.berita.update', $berita->id) : route('admin.berita.store') }}" enctype="multipart/form-data">
        @csrf
        @if(isset($berita))
            @method('PUT')
        @endif
        <div class="mb-3">
            <label for="tanggal_berita" class="form-label">Tanggal Berita</label>
            <input 
                type="date" 
                class="form-control @error('tanggal_berita') is-invalid @enderror" 
                id="tanggal_berita" 
                name="tanggal_berita" 
                value="{{ old('tanggal_berita', isset($berita) ? $berita->tanggal_berita : '') }}" 
                required
            >
            @error('tanggal_berita')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="gambar" class="form-label">Gambar/Video Berita</label>
            <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar" accept="image/*,video/*" {{ isset($berita) ? '' : 'required' }}>
            <small class="form-text text-muted">Format: jpg, jpeg, png, gif, mp4, mov, avi, webm, mkv. Maksimal 1GB.</small>
            @if(isset($berita) && $berita->gambar)
                <div class="mt-2">
                    @php
                        $ext = pathinfo($berita->gambar, PATHINFO_EXTENSION);
                    @endphp
                    @if(in_array(strtolower($ext), ['jpg','jpeg','png','gif']))
                        <img src="{{ asset('storage/' . $berita->gambar) }}" alt="Gambar Berita" style="max-width:180px; border-radius:8px;">
                    @elseif(in_array(strtolower($ext), ['mp4','mov','avi','webm','mkv']))
                        <video src="{{ asset('storage/' . $berita->gambar) }}" controls style="max-width:220px; border-radius:8px;"></video>
                    @endif
                </div>
            @endif
            @error('gambar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi Singkat</label>
            <input type="text" class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" maxlength="255" value="{{ old('deskripsi', isset($berita) ? $berita->deskripsi : '') }}" required>
            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="isi" class="form-label">Isi Berita</label>
            <textarea class="form-control @error('isi') is-invalid @enderror" id="isi" name="isi" rows="7" required>{{ old('isi', isset($berita) ? $berita->isi : '') }}</textarea>
            @error('isi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="link_resource" class="form-label">Link Resource (Opsional)</label>
            <input type="text" class="form-control @error('link_resource') is-invalid @enderror" id="link_resource" name="link_resource" value="{{ old('link_resource', isset($berita) ? $berita->link_resource : '') }}">
            @error('link_resource')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary ms-2">Batal</a>
    </form>
</div>
@endsection

@section('scripts')
<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('isi');
</script>
@endsection 