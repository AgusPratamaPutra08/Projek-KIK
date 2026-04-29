@php
    use App\Models\IaModels;
@endphp

@extends('admin.layouts.app')

@section('title', 'Manage IA - Admin')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manage IA</h1>
    </div>

    <div class="mb-4">
        <a href="{{ route('admin.ia.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah IA
        </a>
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="fas fa-file-excel"></i> Import Excel
        </button>
    </div>

    <!-- Modal Import Excel -->
    <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <form action="{{ route('admin.ia.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
              <h5 class="modal-title" id="importModalLabel">Import Data IA dari Excel</h5>
              <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label for="file_excel">Pilih File Excel (.xlsx, .xls)</label>
                <input type="file" class="form-control" id="file_excel" name="file_excel" accept=".xlsx,.xls" required>
              </div>
              <small>Pastikan format kolom sesuai template. <a href="{{ route('admin.ia.template') }}">Download Template</a></small>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-success">Import</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar IA</h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <form action="{{ route('admin.ia.index') }}" method="GET" class="d-flex">
                        <input type="text" name="q" class="form-control me-2" placeholder="Cari judul, nama IA, daerah asal, status, komunitas..." value="{{ request('q') }}">
                        <button class="btn btn-primary me-2" type="submit">Cari</button>
                        <a href="{{ route('admin.ia.index') }}" class="btn btn-secondary">Reset</a>
                    </form>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Media</th>
                            <th>Link Resource</th>
                            <th>Judul</th>
                            <th>Nama IA</th>
                            <th>Komunitas Asal</th>
                            <th>Daerah Asal</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ias as $ia)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if($ia->gambar)
                                    <img src="{{ asset('storage/gambar/' . $ia->gambar) }}" alt="{{ $ia->judul }}" style="max-width: 80px; max-height: 80px;">
                                @else
                                    <span class="text-muted">No cover</span>
                                @endif
                            </td>
                            <td>
                                @if(isset($ia->media) && is_array($ia->media))
                                    @foreach($ia->media as $idx => $media)
                                        @if(Str::endsWith($media, ['.jpg','.jpeg','.png','.gif']))
                                            <img src="{{ asset('media/' . $media) }}" alt="media" style="max-width: 60px; max-height: 60px; margin:2px; cursor:pointer;" data-bs-toggle="modal" data-bs-target="#previewModal" data-media-type="image" data-media-src="{{ asset('media/' . $media) }}" data-media-id="media-{{ $ia->id }}-{{ $idx }}">
                                        @elseif(Str::endsWith($media, ['.mp4','.webm','.ogg']))
                                            <video src="{{ asset('media/' . $media) }}" style="max-width: 60px; max-height: 60px; margin:2px; cursor:pointer;" data-bs-toggle="modal" data-bs-target="#previewModal" data-media-type="video" data-media-src="{{ asset('media/' . $media) }}" data-media-id="media-{{ $ia->id }}-{{ $idx }}"></video>
                                        @endif
                                    @endforeach
                                @else
                                    <span class="text-muted">No media</span>
                                @endif
                            </td>
                            <td>
                                @if(isset($ia->link_resource) && is_array($ia->link_resource) && count($ia->link_resource) > 0)
                                    @foreach($ia->link_resource as $link)
                                        <a href="{{ $link }}" target="_blank">{{ $link }}</a><br>
                                    @endforeach
                                @elseif(isset($ia->link_resource) && is_string($ia->link_resource) && $ia->link_resource)
                                    <a href="{{ $ia->link_resource }}" target="_blank">{{ $ia->link_resource }}</a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $ia->judul }}</td>
                            <td>{{ $ia->nama_ia ?? '-' }}</td>
                            <td>{{ $ia->komunitas_asal ?? '-' }}</td>
                            <td>{{ $ia->daerah_asal ?? '-' }}</td>
                            <td>
                                @php
                                    $statusClass = match($ia->status) {
                                        'telah divalidasi' => 'badge-success',
                                        'telah diperbaiki' => 'badge-info',
                                        'permohonan baru' => 'badge-primary',
                                        'proses perbaikan' => 'badge-warning',
                                        'perbaikan ulang' => 'badge-danger',
                                        default => 'badge-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }} " style="background-color: {{
                                    $statusClass === 'badge-success' ? '#28a745' :
                                    ($statusClass === 'badge-info' ? '#17a2b8' :
                                    ($statusClass === 'badge-primary' ? '#007bff' :
                                    ($statusClass === 'badge-warning' ? '#ffc107' :
                                    ($statusClass === 'badge-danger' ? '#dc3545' : '#6c757d'))))
                                }}; color: white;">
                                    {{ ucwords($ia->status) }}
                                </span>
                            </td>
                            <td>{{ $ia->created_at ? $ia->created_at->format('d M Y') : '-' }}</td>
                            <td>
                                <a href="{{ route('admin.ia.edit', $ia->id) }}" 
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.ia.destroy', $ia->id) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            

        </div>
    </div>
</div>

<!-- Modal Preview Media -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="previewModalLabel">Preview Media</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center" id="previewModalBody">
        <!-- Media akan diinject via JS -->
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-secondary" id="prevMediaBtn">&laquo; Sebelumnya</button>
        <button type="button" class="btn btn-secondary" id="nextMediaBtn">Berikutnya &raquo;</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
let currentMediaList = [];
let currentMediaIndex = 0;

document.addEventListener('DOMContentLoaded', function() {
    const previewModal = document.getElementById('previewModal');
    const previewBody = document.getElementById('previewModalBody');
    const prevBtn = document.getElementById('prevMediaBtn');
    const nextBtn = document.getElementById('nextMediaBtn');

    // Helper untuk render media
    function renderMedia(idx) {
        if (!currentMediaList.length) return;
        const media = currentMediaList[idx];
        let html = '';
        if (media.type === 'image') {
            html = `<img src="${media.src}" style="max-width:100%;max-height:70vh;">`;
        } else if (media.type === 'video') {
            html = `<video src="${media.src}" controls autoplay style="max-width:100%;max-height:70vh;"></video>`;
        }
        if (previewBody) previewBody.innerHTML = html;
    }

    // Event delegation untuk klik media
    document.addEventListener('click', function(e) {
        const el = e.target;
        if (el.matches('[data-bs-toggle="modal"][data-bs-target="#previewModal"]')) {
            // Ambil semua media pada baris yang sama
            const tr = el.closest('tr');
            const mediaEls = tr.querySelectorAll('[data-bs-toggle="modal"][data-bs-target="#previewModal"]');
            currentMediaList = [];
            let clickedIdx = 0;
            mediaEls.forEach((m, i) => {
                const type = m.getAttribute('data-media-type');
                const src = m.getAttribute('data-media-src');
                currentMediaList.push({type, src});
                if (m === el) clickedIdx = i;
            });
            currentMediaIndex = clickedIdx;
            renderMedia(currentMediaIndex);
        }
    });

    // Next/Prev button
    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            if (!currentMediaList.length) return;
            currentMediaIndex = (currentMediaIndex - 1 + currentMediaList.length) % currentMediaList.length;
            renderMedia(currentMediaIndex);
        });
    }
    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            if (!currentMediaList.length) return;
            currentMediaIndex = (currentMediaIndex + 1) % currentMediaList.length;
            renderMedia(currentMediaIndex);
        });
    }

    if (previewModal) {
        previewModal.addEventListener('hidden.bs.modal', function () {
            if (previewBody) previewBody.innerHTML = '';
            currentMediaList = [];
            currentMediaIndex = 0;
        });
    }
});
</script>
@endpush 