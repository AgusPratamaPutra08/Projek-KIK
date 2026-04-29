@extends('user.app')

@section('title', 'Hasil Pencarian - ' . ($query ?? 'Pencarian'))

@section('content')
<div class="container py-5" style="padding-top: 120px !important;">
    <!-- Search Header -->
    <div class="search-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <form method="GET" action="{{ url('/search') }}" class="d-flex">
                    <div class="input-group flex-grow-1 me-3">
                        <input type="text" name="q" class="form-control form-control-lg border-2" 
                               placeholder="Cari kekayaan intelektual..." 
                               value="{{ $query }}" 
                               autocomplete="off"
                               id="searchInput">
                        <select name="category" class="form-select border-2" style="max-width: 200px;">
                            <option value="">Semua Kategori</option>
                            <option value="ebt" {{ $category == 'ebt' ? 'selected' : '' }}>Ekspresi Budaya Tradisional</option>
                            <option value="pt" {{ $category == 'pt' ? 'selected' : '' }}>Pengetahuan Tradisional</option>
                            <option value="ig" {{ $category == 'ig' ? 'selected' : '' }}>Indikasi Geografis</option>
                            <option value="sdg" {{ $category == 'sdg' ? 'selected' : '' }}>Sumber Daya Genetik</option>
                            <option value="pig" {{ $category == 'pig' ? 'selected' : '' }}>Potensi Indikasi Geografis</option>
                            <option value="ia" {{ $category == 'ia' ? 'selected' : '' }}>Indikasi Asal</option>
                        </select>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Search Stats -->
    @if(isset($totalResults))
    <div class="search-stats mb-4">
        <small class="text-muted">
            Sekitar {{ number_format($totalResults) }} hasil ({{ $searchTime }} detik)
            @if($query)
                untuk "<strong>{{ $query }}</strong>"
            @endif
            @if($category)
                dalam kategori <strong>
                    @switch($category)
                        @case('ebt')
                            Ekspresi Budaya Tradisional
                            @break
                        @case('pt')
                            Pengetahuan Tradisional
                            @break
                        @case('ig')
                            Indikasi Geografis
                            @break
                        @case('sdg')
                            Sumber Daya Genetik
                            @break
                        @case('pig')
                            Potensi Indikasi Geografis
                            @break
                        @case('ia')
                            Indikasi Asal
                            @break
                        @default
                            {{ $category }}
                    @endswitch
                </strong>
            @endif
        </small>
    </div>
    @endif

    <!-- Error Message -->
    @if(isset($error))
    <div class="alert alert-danger" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        {{ $error }}
    </div>
    @endif

    <!-- No Results or Info Message -->
    @if(isset($message))
    <div class="alert alert-info" role="alert">
        <i class="fas fa-info-circle me-2"></i>
        {{ $message }}
    </div>
    @endif

    <!-- Search Results -->
    @if($results && $results->count() > 0)
    <div class="search-results">
        @foreach($results as $result)
        <div class="search-result-item mb-4 p-4 bg-white rounded-3 shadow-sm border">
            <div class="row">
                @if(isset($result->gambar) && $result->gambar)
                <div class="col-md-2">
                    <img src="{{ asset('storage/gambar/' . $result->gambar) }}" 
                         alt="{{ $result->judul ?? $result->nama ?? 'Image' }}" 
                         class="img-fluid rounded" 
                         style="width: 100%; height: 80px; object-fit: cover;">
                </div>
                <div class="col-md-10">
                @else
                <div class="col-12">
                @endif
                    <!-- Title and Category -->
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h5 class="mb-1">
                                <a href="{{ $result->view_url ?? '#' }}" class="text-decoration-none text-primary fw-bold">
                                    {{ $result->judul ?? $result->nama ?? $result->name ?? 'Tanpa Judul' }}
                                </a>
                            </h5>
                            <small class="text-success fw-semibold">
                                <i class="fas fa-tag me-1"></i>
                                {{ $result->category_name ?? 'Kategori Tidak Dikenal' }}
                            </small>
                        </div>
                        @if(isset($result->status))
                        <span class="badge bg-{{ $result->status == 'active' ? 'success' : 'secondary' }}">
                            {{ ucfirst($result->status) }}
                        </span>
                        @endif
                    </div>

                    <!-- Snippet/Description -->
                    <div class="search-snippet">
                        <p class="mb-2 text-dark">
                            {!! $result->snippet ?? Str::limit($result->deskripsi ?? $result->description ?? 'Tidak ada deskripsi tersedia.', 200) !!}
                        </p>
                    </div>

                    <!-- Additional Info -->
                    <div class="search-meta">
                        <small class="text-muted">
                            @if(isset($result->created_at))
                                <i class="fas fa-calendar me-1"></i>
                                {{ $result->created_at->format('d M Y') }}
                            @endif
                            @if(isset($result->alamat) && $result->alamat)
                                <i class="fas fa-map-marker-alt ms-3 me-1"></i>
                                {{ Str::limit($result->alamat, 50) }}
                            @endif
                        </small>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if(isset($totalPages) && $totalPages > 1)
    <nav aria-label="Search results pagination" class="mt-5">
        <ul class="pagination justify-content-center">
            <!-- Previous Page -->
            @if($currentPage > 1)
            <li class="page-item">
                <a class="page-link" href="{{ url('/search') }}?q={{ urlencode($query) }}&category={{ $category }}&page={{ $currentPage - 1 }}">
                    <i class="fas fa-chevron-left"></i> Sebelumnya
                </a>
            </li>
            @endif

            <!-- First Page -->
            @if($currentPage > 3)
            <li class="page-item">
                <a class="page-link" href="{{ url('/search') }}?q={{ urlencode($query) }}&category={{ $category }}&page=1">1</a>
            </li>
            @if($currentPage > 4)
            <li class="page-item disabled"><span class="page-link">...</span></li>
            @endif
            @endif

            <!-- Page Numbers -->
            @for($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++)
            <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                @if($i == $currentPage)
                <span class="page-link">{{ $i }}</span>
                @else
                <a class="page-link" href="{{ url('/search') }}?q={{ urlencode($query) }}&category={{ $category }}&page={{ $i }}">{{ $i }}</a>
                @endif
            </li>
            @endfor

            <!-- Last Page -->
            @if($currentPage < $totalPages - 2)
            @if($currentPage < $totalPages - 3)
            <li class="page-item disabled"><span class="page-link">...</span></li>
            @endif
            <li class="page-item">
                <a class="page-link" href="{{ url('/search') }}?q={{ urlencode($query) }}&category={{ $category }}&page={{ $totalPages }}">{{ $totalPages }}</a>
            </li>
            @endif

            <!-- Next Page -->
            @if($currentPage < $totalPages)
            <li class="page-item">
                <a class="page-link" href="{{ url('/search') }}?q={{ urlencode($query) }}&category={{ $category }}&page={{ $currentPage + 1 }}">
                    Selanjutnya <i class="fas fa-chevron-right"></i>
                </a>
            </li>
            @endif
        </ul>
    </nav>
    @endif

    @elseif($query && (!isset($message) || empty($message)))
    <!-- No Results Found -->
    <div class="no-results text-center py-5">
        <div class="mb-4">
            <i class="fas fa-search fa-4x text-muted mb-3"></i>
            <h3 class="h4 text-muted">Tidak ada hasil ditemukan</h3>
            <p class="text-muted mb-4">
                Pencarian untuk "<strong>{{ $query }}</strong>" tidak menghasilkan hasil.
            </p>
        </div>
        
        <div class="suggestions">
            <h6 class="fw-bold mb-3">Saran:</h6>
            <ul class="list-unstyled text-muted">
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Pastikan semua kata dieja dengan benar</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Coba kata kunci yang berbeda</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Coba kata kunci yang lebih umum</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Coba kategori yang berbeda</li>
            </ul>
        </div>
        
        <a href="{{ url('/') }}" class="btn btn-outline-primary mt-3">
            <i class="fas fa-home me-2"></i>Kembali ke Beranda
        </a>
    </div>
    @endif
</div>

<style>
.search-result-item {
    transition: all 0.2s ease;
}

.search-result-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
}

.search-snippet mark {
    background-color: #fff3cd;
    padding: 1px 2px;
    font-weight: 600;
}

.search-header .form-control:focus,
.search-header .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.pagination .page-link {
    color: #0d6efd;
    border: 1px solid #dee2e6;
}

.pagination .page-item.active .page-link {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

.pagination .page-link:hover {
    color: #0a58ca;
    background-color: #e9ecef;
    border-color: #dee2e6;
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    
    // Auto-suggestions (if you want to implement)
    let suggestionTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(suggestionTimeout);
        const query = this.value.trim();
        
        if (query.length >= 2) {
            suggestionTimeout = setTimeout(() => {
                // Implement auto-suggestions here if needed
                // fetch(`/search/suggest?q=${encodeURIComponent(query)}`)
            }, 300);
        }
    });
    
    // Focus search input on page load
    if (searchInput && searchInput.value) {
        searchInput.focus();
        searchInput.setSelectionRange(searchInput.value.length, searchInput.value.length);
    }
});
</script>
@endsection