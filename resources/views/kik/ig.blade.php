@extends('user.app')

@section('title', 'Detail Indikasi Geografis')

@section('content')
<div class="container py-5" style="margin-top: 100px;">
    
    @if(isset($item) && $item)
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Header Section -->
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <div class="bg-primary text-white rounded p-3">
                                    <i class="fas fa-map-marker-alt fa-2x"></i>
                                </div>
                            </div>
                            <div class="col">
                                <h1 class="h3 mb-2">{{ $item->judul ?? 'Indikasi Geografis' }}</h1>
                                <div class="row text-muted">
                                    <div class="col-md-4">
                                        <small>No. Indikasi Geografis</small><br>
                                        <strong>{{ $item->no_indikasi_geografis ?? 'ID G 000000112' }}</strong>
                                    </div>
                                    <div class="col-md-4">
                                        <small>Tanggal Pemberian</small><br>
                                        <strong>{{ $item->tgl_pemberian ? $item->tgl_pemberian->format('Y-m-d') : '2023-08-04' }}</strong>
                                    </div>
                                    <div class="col-md-4">
                                        <small>Status</small><br>
                                        <span class="badge bg-success">{{ $item->status ? ucfirst($item->status) : '(GI) Didaftar' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Image Section -->
                @if($item->logo)
                    <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="text-center">
                                @if(Storage::disk('public')->exists('' . $item->logo))
                                    <img src="{{ asset('storage/' . $item->logo) }}"
                                         alt="{{ $item->judul ?? 'Indikasi Geografis' }}"
                                         class="img-fluid rounded"
                                         style="max-height: 400px; width: auto;">
                                @else
                                    <div class="bg-light p-5 rounded">
                                        <i class="fas fa-image fa-3x text-muted mb-3"></i>
                                        <p class="text-muted mb-0">Logo tidak tersedia</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Information Grid -->
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">Informasi Umum</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Nomor BRIG</small><br>
                                <strong>-</strong>
                            </div>
                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Tanggal Publikasi</small><br>
                                <strong>2023-02-22</strong>
                            </div>
                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Nomor Permohonan</small><br>
                                <strong>E-IG.15.2022.000007</strong>
                            </div>
                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Tanggal Penerimaan</small><br>
                                <strong>2022-12-22</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content Sections -->
                @if($item->karakteristik)
                    <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-3">
                                <i class="fas fa-star text-primary me-2"></i>Karakteristik
                            </h5>
                            <div class="text-justify">
                                {!! nl2br(e($item->karakteristik)) !!}
                            </div>
                        </div>
                    </div>
                @endif

                @if($item->lingkungan)
                    <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-3">
                                <i class="fas fa-leaf text-primary me-2"></i>Lingkungan
                            </h5>
                            <div class="text-justify">
                                {!! nl2br(e($item->lingkungan)) !!}
                            </div>
                        </div>
                    </div>
                @endif

                @if($item->batas_wilayah)
                    <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-3">
                                <i class="fas fa-map text-primary me-2"></i>Batas Wilayah
                            </h5>
                            <div class="text-justify">
                                {!! nl2br(e($item->batas_wilayah)) !!}
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Pemilik Section -->
                @if($item->nama_pemilik)
                    <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-3">
                                <i class="fas fa-user text-primary me-2"></i>Pemilik
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama</th>
                                            <th>Alamat</th>
                                            <th>Kewarganegaraan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $item->nama_pemilik }}</td>
                                            <td>{{ $item->daerah_asal ?? 'Kel. Attang Salo Kec. Marang' }}</td>
                                            <td>ID</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Konsultan Section -->
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">
                            <i class="fas fa-briefcase text-primary me-2"></i>Konsultan
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama</th>
                                        <th>Alamat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Konsultan data can be added here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="text-center text-muted mb-4">
                    <small>Data per {{ now()->format('F j, Y') }}</small>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <a href="{{ route('list.iglist') }}" class="btn btn-primary w-100 mb-3">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Pencarian
                        </a>
                        
                        <div class="border-top pt-3">
                            <h6 class="font-weight-bold mb-3">Permohonan dengan nama pemilik yang sama</h6>
                            <div class="text-muted">
                                <small>{{ $item->nama_pemilik ?? 'Masyarakat Perlindungan Indikasi Geografis Jeruk Pamelo Pangkep' }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @else
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="alert alert-warning text-center p-5">
                    <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                    <h4 class="mb-3">Data Tidak Ditemukan</h4>
                    <p class="mb-4">Data Indikasi Geografis yang Anda cari tidak tersedia atau telah dihapus.</p>
                    <a href="{{ route('list.iglist') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i>
                        Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

@section('styles')
<style>
    .card {
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
    }
    
    .text-justify {
        text-align: justify;
    }
    
    .badge {
        font-size: 0.875rem;
        padding: 0.5rem 1rem;
    }
    
    .table th {
        font-weight: 600;
        background-color: #f8f9fa;
    }
    
    .btn-primary {
        background-color: #313e5e;
        border-color: #313e5e;
    }
    
    .btn-primary:hover {
        background-color: #2a3449;
        border-color: #2a3449;
    }
    
    .text-primary {
        color: #313e5e !important;
    }
    
    .bg-primary {
        background-color: #313e5e !important;
    }
    
    .shadow-sm {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
    }
</style>
@endsection
