@extends('user.app')

@section('title', 'Data KIK - ' . ($dbRegionName ?? $region ?? 'Kabupaten'))

@section('content')
<div class="container py-5" style="padding-top: 120px !important;">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $dbRegionName ?? $region ?? 'Kabupaten' }}</li>
                </ol>
            </nav>
            
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-2">{{ $dbRegionName ?? $region ?? 'Kabupaten' }}</h1>
                    <p class="text-muted mb-0">Total {{ $totalResults ?? 0 }} data Kekayaan Intelektual Komunal</p>
                </div>
                <div class="text-end">
                    <div class="d-flex gap-2">
                        <span class="badge bg-primary">{{ $stats['ebt'] ?? 0 }} EBT</span>
                        <span class="badge bg-success">{{ $stats['pt'] ?? 0 }} PT</span>
                        <span class="badge bg-info">{{ $stats['ig'] ?? 0 }} IG</span>
                        <span class="badge bg-warning">{{ $stats['sdg'] ?? 0 }} SDG</span>
                        <span class="badge bg-secondary">{{ $stats['pig'] ?? 0 }} PIG</span>
                        <span class="badge bg-dark">{{ $stats['ia'] ?? 0 }} IA</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-2 col-sm-4 col-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-primary mb-2">
                        <i class="fas fa-music fa-2x"></i>
                    </div>
                    <h4 class="mb-1">{{ $stats['ebt'] ?? 0 }}</h4>
                    <small class="text-muted">EBT</small>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-sm-4 col-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-success mb-2">
                        <i class="fas fa-brain fa-2x"></i>
                    </div>
                    <h4 class="mb-1">{{ $stats['pt'] ?? 0 }}</h4>
                    <small class="text-muted">PT</small>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-sm-4 col-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-info mb-2">
                        <i class="fas fa-map-marker-alt fa-2x"></i>
                    </div>
                    <h4 class="mb-1">{{ $stats['ig'] ?? 0 }}</h4>
                    <small class="text-muted">IG</small>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-sm-4 col-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-warning mb-2">
                        <i class="fas fa-seedling fa-2x"></i>
                    </div>
                    <h4 class="mb-1">{{ $stats['sdg'] ?? 0 }}</h4>
                    <small class="text-muted">SDG</small>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-sm-4 col-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-danger mb-2">
                        <i class="fas fa-map fa-2x"></i>
                    </div>
                    <h4 class="mb-1">{{ $stats['pig'] ?? 0 }}</h4>
                    <small class="text-muted">PIG</small>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-sm-4 col-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-secondary mb-2">
                        <i class="fas fa-flag fa-2x"></i>
                    </div>
                    <h4 class="mb-1">{{ $stats['ia'] ?? 0 }}</h4>
                    <small class="text-muted">IA</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-tabs" id="categoryTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">
                        Semua ({{ $totalResults }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="ebt-tab" data-bs-toggle="tab" data-bs-target="#ebt" type="button" role="tab">
                        EBT ({{ $stats['ebt'] ?? 0 }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pt-tab" data-bs-toggle="tab" data-bs-target="#pt" type="button" role="tab">
                        PT ({{ $stats['pt'] ?? 0 }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="ig-tab" data-bs-toggle="tab" data-bs-target="#ig" type="button" role="tab">
                        IG ({{ $stats['ig'] ?? 0 }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="sdg-tab" data-bs-toggle="tab" data-bs-target="#sdg" type="button" role="tab">
                        SDG ({{ $stats['sdg'] ?? 0 }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pig-tab" data-bs-toggle="tab" data-bs-target="#pig" type="button" role="tab">
                        PIG ({{ $stats['pig'] ?? 0 }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="ia-tab" data-bs-toggle="tab" data-bs-target="#ia" type="button" role="tab">
                        IA ({{ $stats['ia'] ?? 0 }})
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <!-- Tab Content -->
    <div class="tab-content" id="categoryTabContent">
        <!-- All Results -->
        <div class="tab-pane fade show active" id="all" role="tabpanel">
            <div class="row g-4">
                @forelse($allResults as $result)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        @if(isset($result->gambar) && $result->gambar)
                        <img src="{{ asset('storage/gambar/' . $result->gambar) }}" 
                             class="card-img-top" 
                             alt="{{ $result->judul ?? $result->nama ?? 'Image' }}"
                             style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-primary">{{ $result->category_name }}</span>
                                <small class="text-muted">{{ $result->created_at ? \Carbon\Carbon::parse($result->created_at)->format('d M Y') : '' }}</small>
                            </div>
                            <h5 class="card-title">{{ $result->judul ?? $result->nama ?? 'Judul Tidak Tersedia' }}</h5>
                            <p class="card-text text-muted">
                                {{ Str::limit($result->deskripsi ?? $result->keterangan ?? 'Deskripsi tidak tersedia', 100) }}
                            </p>
                            <a href="{{ $result->view_url }}" class="btn btn-outline-primary btn-sm">
                                Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h5>Tidak ada data ditemukan</h5>
                        <p class="text-muted">Belum ada data KIK yang terdaftar untuk kabupaten ini.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>

        <!-- EBT Results -->
        <div class="tab-pane fade" id="ebt" role="tabpanel">
            <div class="row g-4">
                @forelse($ebtResults as $result)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        @if(isset($result->gambar) && $result->gambar)
                        <img src="{{ asset('storage/gambar/' . $result->gambar) }}" 
                             class="card-img-top" 
                             alt="{{ $result->judul ?? 'Image' }}"
                             style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-primary">EBT</span>
                                <small class="text-muted">{{ $result->created_at ? \Carbon\Carbon::parse($result->created_at)->format('d M Y') : '' }}</small>
                            </div>
                            <h5 class="card-title">{{ $result->judul ?? 'Judul Tidak Tersedia' }}</h5>
                            <p class="card-text text-muted">
                                {{ Str::limit($result->deskripsi ?? 'Deskripsi tidak tersedia', 100) }}
                            </p>
                            <a href="{{ route('ebt.show', $result->id) }}" class="btn btn-outline-primary btn-sm">
                                Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-music fa-3x text-muted mb-3"></i>
                        <h5>Tidak ada data EBT</h5>
                        <p class="text-muted">Belum ada data Ekspresi Budaya Tradisional yang terdaftar.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>

        <!-- PT Results -->
        <div class="tab-pane fade" id="pt" role="tabpanel">
            <div class="row g-4">
                @forelse($ptResults as $result)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        @if(isset($result->gambar) && $result->gambar)
                        <img src="{{ asset('storage/gambar/' . $result->gambar) }}" 
                             class="card-img-top" 
                             alt="{{ $result->judul ?? 'Image' }}"
                             style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-success">PT</span>
                                <small class="text-muted">{{ $result->created_at ? \Carbon\Carbon::parse($result->created_at)->format('d M Y') : '' }}</small>
                            </div>
                            <h5 class="card-title">{{ $result->judul ?? 'Judul Tidak Tersedia' }}</h5>
                            <p class="card-text text-muted">
                                {{ Str::limit($result->deskripsi ?? 'Deskripsi tidak tersedia', 100) }}
                            </p>
                            <a href="{{ route('pt.show', $result->id) }}" class="btn btn-outline-success btn-sm">
                                Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-brain fa-3x text-muted mb-3"></i>
                        <h5>Tidak ada data PT</h5>
                        <p class="text-muted">Belum ada data Pengetahuan Tradisional yang terdaftar.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>

        <!-- IG Results -->
        <div class="tab-pane fade" id="ig" role="tabpanel">
            <div class="row g-4">
                @forelse($igResults as $result)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        @if(isset($result->logo) && $result->logo)
                        <img src="{{ asset('storage/gambar/' . $result->logo) }}" 
                             class="card-img-top" 
                             alt="{{ $result->nama ?? 'Image' }}"
                             style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-info">IG</span>
                                <small class="text-muted">{{ $result->created_at ? \Carbon\Carbon::parse($result->created_at)->format('d M Y') : '' }}</small>
                            </div>
                            <h5 class="card-title">{{ $result->nama ?? 'Nama Tidak Tersedia' }}</h5>
                            <p class="card-text text-muted">
                                {{ Str::limit($result->keterangan ?? 'Keterangan tidak tersedia', 100) }}
                            </p>
                            <a href="{{ route('ig.show', $result->id) }}" class="btn btn-outline-info btn-sm">
                                Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                        <h5>Tidak ada data IG</h5>
                        <p class="text-muted">Belum ada data Indikasi Geografis yang terdaftar.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>

        <!-- SDG Results -->
        <div class="tab-pane fade" id="sdg" role="tabpanel">
            <div class="row g-4">
                @forelse($sdgResults as $result)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        @if(isset($result->gambar) && $result->gambar)
                        <img src="{{ asset('storage/gambar/' . $result->gambar) }}" 
                             class="card-img-top" 
                             alt="{{ $result->judul ?? 'Image' }}"
                             style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-warning">SDG</span>
                                <small class="text-muted">{{ $result->created_at ? \Carbon\Carbon::parse($result->created_at)->format('d M Y') : '' }}</small>
                            </div>
                            <h5 class="card-title">{{ $result->judul ?? 'Judul Tidak Tersedia' }}</h5>
                            <p class="card-text text-muted">
                                {{ Str::limit($result->deskripsi ?? 'Deskripsi tidak tersedia', 100) }}
                            </p>
                            <a href="{{ route('sdg.show', $result->id) }}" class="btn btn-outline-warning btn-sm">
                                Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-seedling fa-3x text-muted mb-3"></i>
                        <h5>Tidak ada data SDG</h5>
                        <p class="text-muted">Belum ada data Sumber Daya Genetik yang terdaftar.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>

        <!-- PIG Results -->
        <div class="tab-pane fade" id="pig" role="tabpanel">
            <div class="row g-4">
                @forelse($pigResults as $result)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        @if(isset($result->gambar) && $result->gambar)
                        <img src="{{ asset('storage/gambar/' . $result->gambar) }}" 
                             class="card-img-top" 
                             alt="{{ $result->judul ?? 'Image' }}"
                             style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-danger">PIG</span>
                                <small class="text-muted">{{ $result->created_at ? \Carbon\Carbon::parse($result->created_at)->format('d M Y') : '' }}</small>
                            </div>
                            <h5 class="card-title">{{ $result->judul ?? 'Judul Tidak Tersedia' }}</h5>
                            <p class="card-text text-muted">
                                {{ Str::limit($result->deskripsi ?? 'Deskripsi tidak tersedia', 100) }}
                            </p>
                            <a href="{{ route('pig.show', $result->id) }}" class="btn btn-outline-danger btn-sm">
                                Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-map fa-3x text-muted mb-3"></i>
                        <h5>Tidak ada data PIG</h5>
                        <p class="text-muted">Belum ada data Potensi Indikasi Geografis yang terdaftar.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>

        <!-- IA Results -->
        <div class="tab-pane fade" id="ia" role="tabpanel">
            <div class="row g-4">
                @forelse($iaResults as $result)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        @if(isset($result->gambar) && $result->gambar)
                        <img src="{{ asset('storage/gambar/' . $result->gambar) }}" 
                             class="card-img-top" 
                             alt="{{ $result->judul ?? 'Image' }}"
                             style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-secondary">IA</span>
                                <small class="text-muted">{{ $result->created_at ? \Carbon\Carbon::parse($result->created_at)->format('d M Y') : '' }}</small>
                            </div>
                            <h5 class="card-title">{{ $result->judul ?? 'Judul Tidak Tersedia' }}</h5>
                            <p class="card-text text-muted">
                                {{ Str::limit($result->deskripsi ?? 'Deskripsi tidak tersedia', 100) }}
                            </p>
                            <a href="{{ route('ia.show', $result->id) }}" class="btn btn-outline-secondary btn-sm">
                                Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-flag fa-3x text-muted mb-3"></i>
                        <h5>Tidak ada data IA</h5>
                        <p class="text-muted">Belum ada data Indikasi Asal yang terdaftar.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle tab switching
    const tabs = document.querySelectorAll('[data-bs-toggle="tab"]');
    tabs.forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            const target = this.getAttribute('data-bs-target');
            
            // Remove active class from all tabs and panes
            document.querySelectorAll('.nav-link').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('show', 'active'));
            
            // Add active class to clicked tab and target pane
            this.classList.add('active');
            document.querySelector(target).classList.add('show', 'active');
        });
    });
});
</script>
@endpush
@endsection 