@php
    use App\Models\IndikasiGeografis;
@endphp

@extends('admin.layouts.app')

@section('title', 'Manage Indikasi Geografis - Admin')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manage Indikasi Geografis</h1>
    </div>

    <div class="mb-4">
        <a href="{{ route('admin.indikasi-geografis.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Indikasi Geografis
        </a>
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="fas fa-file-excel"></i> Import Excel
        </button>
        <a href="{{ route('admin.indikasi-geografis.template.page') }}" class="btn btn-info">
            <i class="fas fa-download"></i> Download Template Excel
        </a>
    </div>

    <!-- Modal Import Excel -->
    <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <form action="{{ route('admin.indikasi-geografis.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
              <h5 class="modal-title" id="importModalLabel">Import Data Indikasi Geografis dari Excel</h5>
              <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label for="file_excel" class="form-label">Pilih File Excel (.xlsx, .xls)</label>
                <input type="file" class="form-control" id="file_excel" name="file_excel" accept=".xlsx,.xls" required>
                <div class="form-text">Pastikan format kolom sesuai template. <a href="{{ route('admin.indikasi-geografis.template.page') }}">Download Template</a></div>
              </div>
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

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Indikasi Geografis</h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <form action="{{ route('admin.indikasi-geografis.index') }}" method="GET" class="d-flex">
                        <input type="text" name="q" class="form-control me-2" placeholder="Cari no. indikasi geografis, judul, nama pemilik, status..." value="{{ request('q') }}">
                        <button class="btn btn-primary me-2" type="submit">Cari</button>
                        <a href="{{ route('admin.indikasi-geografis.index') }}" class="btn btn-secondary">Reset</a>
                    </form>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Logo</th>
                            <th>No. Indikasi Geografis</th>
                            <th>Judul</th>
                            <th>Nama Pemilik</th>
                            <th>Status</th>
                            <th>Tanggal Pemberian</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($indikasiGeografis as $indikasi_geografi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if($indikasi_geografi->logo)
                                    <img src="{{ asset('storage/' . $indikasi_geografi->logo) }}" alt="Logo" 
                                         style="max-width: 100px; height: auto;">
                                @else
                                    <span class="text-muted">No logo</span>
                                @endif
                            </td>
                            <td>{{ $indikasi_geografi->no_indikasi_geografis }}</td>
                            <td>{{ $indikasi_geografi->judul }}</td>
                            <td>{{ $indikasi_geografi->nama_pemilik }}</td>
                            <td>
                                @php
                                    $statusClass = match($indikasi_geografi->status) {
                                        'telah divalidasi' => 'badge-success',
                                        'belum divalidasi' => 'badge-warning',
                                        'ditolak' => 'badge-danger',
                                        default => 'badge-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }} " style="background-color: {{ $statusClass === 'badge-success' ? '#28a745' : ($statusClass === 'badge-info' ? '#17a2b8' : ($statusClass === 'badge-warning' ? '#ffc107' : ($statusClass === 'badge-danger' ? '#dc3545' : '#6c757d'))) }}; color: white;">
                                    {{ $indikasi_geografi->status }}
                                </span>
                            </td>
                            <td>{{ $indikasi_geografi->tgl_pemberian ? $indikasi_geografi->tgl_pemberian->format('d M Y') : '-' }}</td>
                            <td>
                                <a href="{{ route('admin.indikasi-geografis.edit', $indikasi_geografi) }}" 
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.indikasi-geografis.destroy', $indikasi_geografi) }}" 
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
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "order": [[ 0, "desc" ]],
            "pageLength": 10,
            "language": {
                "search": "Cari:",
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Tidak ada data yang ditemukan",
                "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                "infoEmpty": "Tidak ada data yang tersedia",
                "infoFiltered": "(difilter dari _MAX_ total data)",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                }
            }
        });
    });
</script>
@endsection