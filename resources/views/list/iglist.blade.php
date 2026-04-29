@extends('user.app')

@section('title', 'Daftar Indikasi Geografis Sulawesi Selatan')

@section('content')
<div class="container py-5" style="padding-top: 120px !important;">
    <!-- Hero Section -->
    <div class="position-relative mb-5 rounded-4 overflow-hidden bg-primary-light">
        <div class="text-center py-4">
            <h1 class="fw-bold mb-3 text-primary-custom">
                Daftar Indikasi Geografis Sulawesi Selatan
            </h1>
            <div class="border-bottom border-3 w-25 mx-auto mt-2" style="border-color: var(--accent-color) !important;"></div>
        </div>
    </div>

    <!-- Search and Filter Section -->
   <div class="bg-white shadow-sm rounded-4 p-4 mb-5">
    <form method="GET" action="{{ route('list.iglist') }}" class="row g-3 align-items-end">
        <div class="col-md-6">
            <label for="search" class="form-label text-muted small">Search</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" 
                       id="search"
                       name="search" 
                       class="form-control border-start-0 shadow-none" 
                       placeholder="Search by name, ID, or description" 
                       value="{{ request('search') }}">
            </div>
        </div>
       
        <div class="col-md-3">
            <button type="submit" class="btn btn-dark w-100 py-2">
                <span class="me-2">Search</span>
                <i class="bi bi-arrow-right"></i>
            </button>
        </div>
        
        <!-- Clear Search Button (optional) -->
        @if(request('search'))
        <div class="col-md-3">
            <a href="{{ route('list.iglist') }}" class="btn btn-outline-secondary w-100 py-2">
                <i class="bi bi-x-circle me-2"></i>Clear
            </a>
        </div>
        @endif
    </form>
</div>

    <!-- Main Content -->
    <div class="row g-4">
        @foreach ($data as $item)
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm hover-card">
                <div class="position-relative">
                    @if($item->logo)
                        <img src="{{ asset('storage/' . $item->logo) }}" alt="{{ $item->judul ?? $item->no_indikasi_geografis }}" class="card-img-top" style="height: 250px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                            <i class="fas fa-map-marker-alt fa-3x text-muted"></i>
                        </div>
                    @endif
                </div>
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-2">{{ $item->judul ?? $item->no_indikasi_geografis }}</h5>
                    <div class="d-flex align-items-center mb-3">
                        <span class="text-white ms-2 bg-secondary px-2 py-1 rounded">{{ $item->daerah_asal }}</span>
                    </div>
                    <p class="card-text text-muted mb-3">{{ \Illuminate\Support\Str::limit($item->karakteristik, 120) }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <div class="col-md-8">
                            <span class="badge bg-primary">{{ ucfirst($item->status) }}</span>
                        </div>
                        <a href="{{ route('ig.show', $item->id) }}" class="btn btn-outline-dark px-3">
                            View Details <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- No Results -->
    @if(count($data) == 0)
    <div class="text-center py-5">
        <img src="{{ asset('img/no-results.svg') }}" alt="No results" style="max-width: 200px;" class="mb-4 opacity-75">
        <h3 class="h4 text-muted">No results found</h3>
        <p class="text-muted mb-4">Try adjusting your search or filter to find what you're looking for.</p>
        <a href="{{ route('list.iglist') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-counterclockwise me-2"></i>Reset Search
        </a>
    </div>
    @endif
    
    <!-- Pagination -->
    @if(count($data) > 0 && $data->lastPage() > 1)
    <div class="d-flex justify-content-center mt-5">
        <nav aria-label="Page navigation">
            <ul class="pagination pagination-sm">
                {{-- Previous Page Link --}}
                @if ($data->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link border-0 bg-transparent">&lsaquo;</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link border-0 text-dark" href="{{ $data->previousPageUrl() }}" rel="prev">&lsaquo;</a>
                    </li>
                @endif
                
                {{-- First Page Link if not close --}}
                @if($data->currentPage() > 3)
                    <li class="page-item">
                        <a class="page-link border-0 text-dark" href="{{ $data->url(1) }}">1</a>
                    </li>
                    @if($data->currentPage() > 4)
                        <li class="page-item disabled"><span class="page-link border-0">...</span></li>
                    @endif
                @endif
                
                {{-- Pagination Elements --}}
                @foreach(range(max(1, $data->currentPage() - 2), min($data->lastPage(), $data->currentPage() + 2)) as $page)
                    @if ($page == $data->currentPage())
                        <li class="page-item active">
                            <span class="page-link bg-dark border-dark">{{ $page }}</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link border-0 text-dark" href="{{ $data->url($page) }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach
                
                {{-- Last Page Link if not close --}}
                @if($data->currentPage() < $data->lastPage() - 2)
                    @if($data->currentPage() < $data->lastPage() - 3)
                        <li class="page-item disabled"><span class="page-link border-0">...</span></li>
                    @endif
                    <li class="page-item">
                        <a class="page-link border-0 text-dark" href="{{ $data->url($data->lastPage()) }}">{{ $data->lastPage() }}</a>
                    </li>
                @endif
                
                {{-- Next Page Link --}}
                @if ($data->hasMorePages())
                    <li class="page-item">
                        <a class="page-link border-0 text-dark" href="{{ $data->nextPageUrl() }}" rel="next">&rsaquo;</a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link border-0 bg-transparent">&rsaquo;</span>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
    @endif
</div>

@section('styles')
<style>
    .hover-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    
    .btn-outline-dark {
        border-width: 1px;
        font-weight: 500;
        border-radius: 25px;
    }
    
    .btn-outline-dark:hover {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: white;
        transform: translateY(-2px);
    }
    
    .rounded-4 {
        border-radius: 15px !important;
    }
    
    .page-link:focus {
        box-shadow: none;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: var(--secondary-color);
        box-shadow: 0 0 0 0.2rem rgba(0, 187, 240, 0.25);
    }
    
    .card {
        border-radius: 15px;
        overflow: hidden;
    }
    
    .bg-primary-light {
        background: linear-gradient(135deg, rgba(0, 87, 146, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
    }
    
    .text-primary-custom {
        color: var(--primary-color) !important;
    }
    
    .badge {
        font-size: 0.75rem;
        padding: 0.5rem 0.75rem;
    }
</style>
@endsection 