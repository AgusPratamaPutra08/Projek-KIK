@extends('admin.layouts.app')

@section('title', 'Daftar Berita')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Daftar Berita</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <a href="{{ route('admin.berita.create') }}" class="btn btn-primary mb-3">+ Tambah Berita</a>
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th width="120">Tanggal</th>
                    <th width="100">Gambar</th>
                    <th>Deskripsi</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($beritas as $berita)
                <tr>
                    <td>{{ $berita->tanggal_berita }}</td>
                    <td>
                        @if($berita->gambar)
                            @php $ext = pathinfo($berita->gambar, PATHINFO_EXTENSION); @endphp
                            @if(in_array(strtolower($ext), ['jpg','jpeg','png','gif']))
                                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="Gambar" style="max-width:70px; border-radius:6px;">
                            @elseif(in_array(strtolower($ext), ['mp4','mov','avi','webm','mkv']))
                                <video src="{{ asset('storage/' . $berita->gambar) }}" style="max-width:70px; border-radius:6px;" controls muted></video>
                                <div><span class="badge bg-info text-dark">Video</span></div>
                            @endif
                        @endif
                    </td>
                    <td>{{ $berita->deskripsi }}</td>
                    <td>
                        <a href="{{ route('admin.berita.edit', $berita->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.berita.destroy', $berita->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin hapus berita ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada berita.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $beritas->links() }}
    </div>
</div>
@endsection 