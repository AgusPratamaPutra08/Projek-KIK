@extends('admin.layouts.app')

@section('title', 'Dashboard Admin - Jelajah KI Sulsel')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        <div class="d-flex align-items-center">
            <span class="mr-2 text-gray-600">{{ now()->format('l, d F Y') }}</span>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">EBT</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $ebt }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-culture fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">PT</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pt }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-building fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">SDG</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $sdg }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-leaf fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">IA</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $ia }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-brain fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-purple shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-purple text-uppercase mb-1">PIG</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pig }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-map-marker-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">IG</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $ig ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Statistics Chart -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Monthly Statistics</h6>
                </div>
                <div class="card-body">
                    <div style="height: 400px;">
                        <canvas id="monthlyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Berita -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-newspaper mr-2"></i>Recent Berita
                    </h6>
                    <a href="{{ route('admin.berita.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua Berita</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recent_berita as $berita)
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex w-100 justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 text-dark font-weight-bold">{{ Str::limit($berita->deskripsi, 40) }}</h6>
                                    <p class="mb-1 text-muted small">{{ Str::limit($berita->isi, 60) }}</p>
                                    <small class="text-muted">
                                        <i class="far fa-calendar-alt mr-1"></i>{{ date('d M Y', strtotime($berita->tanggal_berita)) }}
                                    </small>
                                </div>
                                <div class="ml-3">
                                    <a href="{{ route('admin.berita.show', $berita->id) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="list-group-item border-0 py-3 text-center text-muted">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <p class="mb-0">Belum ada berita</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Items Row -->
    <div class="row">
        <!-- Recent EBT -->
        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-warning">
                        <i class="fas fa-lightbulb mr-2"></i>Recent EBT
                    </h6>
                    <a href="{{ route('admin.ebt.index') }}" class="btn btn-sm btn-outline-warning">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recent_ebt as $item)
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex w-100 justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 text-dark font-weight-bold">{{ Str::limit($item->judul, 30) }}</h6>
                                    <p class="mb-1 text-muted small">{{ Str::limit($item->deskripsi ?? '', 60) }}</p>
                                    <small class="text-muted">
                                        <i class="far fa-calendar-alt mr-1"></i>{{ date('d M Y', strtotime($item->created_at)) }}
                                    </small>
                                </div>
                                <div class="ml-3">
                                    <i class="fas fa-chevron-right text-muted"></i>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="list-group-item border-0 py-3 text-center text-muted">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <p class="mb-0">No recent EBT items</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent PT -->
        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-danger">
                        <i class="fas fa-industry mr-2"></i>Recent PT
                    </h6>
                    <a href="{{ route('admin.pt.index') }}" class="btn btn-sm btn-outline-danger">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recent_pt as $item)
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex w-100 justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 text-dark font-weight-bold">{{ Str::limit($item->judul, 30) }}</h6>
                                    <p class="mb-1 text-muted small">{{ Str::limit($item->deskripsi ?? '', 60) }}</p>
                                    <small class="text-muted">
                                        <i class="far fa-calendar-alt mr-1"></i>{{ date('d M Y', strtotime($item->created_at)) }}
                                    </small>
                                </div>
                                <div class="ml-3">
                                    <i class="fas fa-chevron-right text-muted"></i>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="list-group-item border-0 py-3 text-center text-muted">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <p class="mb-0">No recent PT items</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent SDG -->
        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-secondary">
                        <i class="fas fa-globe mr-2"></i>Recent SDG
                    </h6>
                    <a href="{{ route('admin.sdg.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recent_sdg as $item)
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex w-100 justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 text-dark font-weight-bold">{{ Str::limit($item->judul, 30) }}</h6>
                                    <p class="mb-1 text-muted small">{{ Str::limit($item->deskripsi ?? '', 60) }}</p>
                                    <small class="text-muted">
                                        <i class="far fa-calendar-alt mr-1"></i>{{ date('d M Y', strtotime($item->created_at)) }}
                                    </small>
                                </div>
                                <div class="ml-3">
                                    <i class="fas fa-chevron-right text-muted"></i>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="list-group-item border-0 py-3 text-center text-muted">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <p class="mb-0">No recent SDG items</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent IA -->
        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-dark">
                        <i class="fas fa-cogs mr-2"></i>Recent IA
                    </h6>
                    <a href="{{ route('admin.ia.index') }}" class="btn btn-sm btn-outline-dark">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recent_ia as $item)
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex w-100 justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 text-dark font-weight-bold">{{ Str::limit($item->judul, 30) }}</h6>
                                    <p class="mb-1 text-muted small">{{ Str::limit($item->deskripsi ?? '', 60) }}</p>
                                    <small class="text-muted">
                                        <i class="far fa-calendar-alt mr-1"></i>{{ date('d M Y', strtotime($item->created_at)) }}
                                    </small>
                                </div>
                                <div class="ml-3">
                                    <i class="fas fa-chevron-right text-muted"></i>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="list-group-item border-0 py-3 text-center text-muted">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <p class="mb-0">No recent IA items</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent PIG -->
        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-purple">
                        <i class="fas fa-map-marker-alt mr-2"></i>Recent PIG
                    </h6>
                    <a href="{{ route('admin.pig.index') }}" class="btn btn-sm btn-outline-purple">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recent_pig as $item)
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex w-100 justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 text-dark font-weight-bold">{{ Str::limit($item->judul, 30) }}</h6>
                                    <p class="mb-1 text-muted small">{{ Str::limit($item->deskripsi ?? '', 60) }}</p>
                                    <small class="text-muted">
                                        <i class="far fa-calendar-alt mr-1"></i>{{ date('d M Y', strtotime($item->created_at)) }}
                                    </small>
                                </div>
                                <div class="ml-3">
                                    <i class="fas fa-chevron-right text-muted"></i>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="list-group-item border-0 py-3 text-center text-muted">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <p class="mb-0">No recent PIG items</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent IG -->
        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-chart-line mr-2"></i>Recent IG
                    </h6>
                    <a href="{{ route('admin.indikasi-geografis.index') }}" class="btn btn-sm btn-outline-info">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recent_ig ?? [] as $item)
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex w-100 justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 text-dark font-weight-bold">{{ Str::limit($item->no_indikasi_geografis ?? '', 30) }}</h6>
                                    <p class="mb-1 text-muted small">{{ Str::limit($item->nama_pemilik ?? '', 60) }}</p>
                                    <small class="text-muted">
                                        <i class="far fa-calendar-alt mr-1"></i>{{ date('d M Y', strtotime($item->created_at)) }}
                                    </small>
                                </div>
                                <div class="ml-3">
                                    <i class="fas fa-chevron-right text-muted"></i>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="list-group-item border-0 py-3 text-center text-muted">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <p class="mb-0">No recent IG items</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('monthlyChart').getContext('2d');
    const months = @json($months);
    const monthlyStats = @json($monthly_stats);
    
    // Prepare datasets
    const datasets = [
        {
            label: 'EBT',
            data: months.map((_, index) => monthlyStats.ebt[index + 1] || 0),
            borderColor: '#f6c23e',
            backgroundColor: '#f6c23e20',
        },
        {
            label: 'PT',
            data: months.map((_, index) => monthlyStats.pt[index + 1] || 0),
            borderColor: '#e74a3b',
            backgroundColor: '#e74a3b20',
        },
        {
            label: 'SDG',
            data: months.map((_, index) => monthlyStats.sdg[index + 1] || 0),
            borderColor: '#858796',
            backgroundColor: '#85879620',
        },
        {
            label: 'IA',
            data: months.map((_, index) => monthlyStats.ia[index + 1] || 0),
            borderColor: '#5a5c69',
            backgroundColor: '#5a5c6920',
        },
        {
            label: 'PIG',
            data: months.map((_, index) => monthlyStats.pig[index + 1] || 0),
            borderColor: '#9932cc',
            backgroundColor: '#9932cc20',
        },
        {
            label: 'IG',
            data: months.map((_, index) => monthlyStats.ig ? (monthlyStats.ig[index + 1] || 0) : 0),
            borderColor: '#17a2b8',
            backgroundColor: '#17a2b820',
        }
    ];

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: months,
            datasets: datasets
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>
@endpush 