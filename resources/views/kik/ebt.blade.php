@extends('user.app')

@section('content')
@if(isset($item) && $item)
    <!-- Hero Section dengan Gambar -->
    <div class="container py-5" style="margin-top: 100px;">
        <!-- Header Section -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10">
                <div class="text-center">
                    <h1 class="display-5 fw-bold text-primary mb-3">{{ $item->judul ?? 'Ekspresi Budaya Tradisional' }}</h1>
                    @if($item->daerah_asal)
                        <p class="text-muted fs-5">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            {{ $item->daerah_asal }}
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Gambar Section -->
        @if($item->gambar)
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8">
                    <div class="text-center">
                        @if(Storage::disk('public')->exists('gambar/' . $item->gambar))
                            <img src="{{ asset('storage/gambar/' . $item->gambar) }}" 
                                 alt="{{ $item->judul ?? 'Ekspresi Budaya Tradisional' }}"
                                 class="img-fluid rounded-4 shadow-lg"
                                 style="max-height: 400px; width: auto; max-width: 100%; object-fit: contain;">
                        @else
                            <div class="bg-light p-5 rounded-4 border">
                                <i class="fas fa-image fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-0">Gambar tidak tersedia</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- Status Badge -->
        @if($item->status)
            <div class="row justify-content-center mb-4">
                <div class="col-lg-8">
                    <div class="text-center">
                        <span class="badge bg-success fs-6 px-4 py-2">
                            <i class="fas fa-certificate me-2"></i>
                            {{ ucfirst($item->status) }}
                        </span>
                    </div>
                </div>
            </div>
        @endif

    <!-- Main Content -->
    <div style="background-color: rgb(233, 233, 233);">
        <div class="bg-white container">
            <div class="py-32px px-18px gap-24px flex-column-reverse flex-lg-row row">
                
                <!-- Sidebar -->
                <div class="px-0 col-lg-4 col">
                    <div class="d-flex flex-column gap-30px">
                        
                        <!-- Galeri -->
                        @if($item->media && is_array($item->media) && count($item->media) > 0)
                            <div>
                                <h4>Galeri</h4>
                                <div>
                                    @foreach($item->media as $idx => $media)
                                        @if(Str::endsWith(strtolower($media), ['.jpg','.jpeg','.png','.gif','.webp']))
                                            @if(file_exists(public_path('media/' . $media)))
                                                <div class="_30i9K">
                                                    <img class="col img-detail-gallery rounded _3xuz3" 
                                                         alt="gallery-{{ $idx }}" 
                                                         src="{{ asset('media/' . $media) }}"
                                                         data-bs-toggle="modal" 
                                                         data-bs-target="#previewModal" 
                                                         data-media-type="image" 
                                                         data-media-src="{{ asset('media/' . $media) }}" 
                                                         style="cursor: pointer;">
                                                </div>
                                                </br>
                                            @endif
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Video -->
                        @if($item->media && is_array($item->media))
                            @php
                                $videoFiles = array_filter($item->media, function($media) {
                                    return Str::endsWith(strtolower($media), ['.mp4','.webm','.ogg','.mov']);
                                });
                            @endphp
                            @if(count($videoFiles) > 0)
                                <div>
                                    <h4>Video</h4>
                                    @foreach($videoFiles as $video)
                                        @if(file_exists(public_path('media/' . $video)))
                                            <div class="border r-8">
                                                <video width="100%" height="100%" class="border r-8" controls>
                                                    <source src="{{ asset('media/' . $video) }}" type="video/mp4">
                                                    Browser Anda tidak mendukung tag video.
                                                </video>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        @endif

                        <!-- Daerah Asal -->
                        @if($item->daerah_asal)
                            <div>
                                <h4>Daerah Asal</h4>
                                <div class="d-flex flex-column">
                                    <div>
                                        <h4 class="color-dblue text-center mt-3">{{ $item->daerah_asal }}</h4>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Informasi KIK Terkait -->
                        <div class="border-kik r-8">
                            <div class="title-aside">
                                <h4 class="mb-0">Informasi KIK Terkait</h4>
                            </div>
                            <hr class="color-secondary m-0">
                            <div class="list-info d-flex flex-column gap-12px">
                                @if($item->nama_ki_komunal)
                                    <div class="d-flex border-kik p-info r-8 gap-12px" style="cursor: pointer;">
                                        @if($item->gambar && Storage::disk('public')->exists('gambar/' . $item->gambar))
                                            <img id="info-kik" src="{{ asset('storage/gambar/' . $item->gambar) }}" 
                                                 alt="info-kik" class="info-kik">
                                        @else
                                            <img id="info-kik" src="{{ asset('img/hero1.jpg') }}" 
                                                 alt="info-kik" class="info-kik">
                                        @endif
                                        <div class="d-flex flex-column align-items-start justify-content-start gap-18px">
                                            @if($item->daerah_asal)
                                                <div class="p-small fw-medium bg-dblue p-mark r-4 text-white">
                                                    {{ $item->daerah_asal }}
                                                </div>
                                            @endif
                                            <p class="p-large fw-medium text-dark mb-0">{{ $item->nama_ki_komunal }}</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="px-0 col">
                    <div>
                        <!-- Tanggal -->
                        <div class="d-flex justify-content-start">
                            <div class="d-flex align-items-center gap-8px">
                                <span class="svg-icon svg-icon svg-icon-2x svg-icon-lg-2x me-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" class="mh-50px">
                                        <path d="M8 14C7.71667 14 7.479 13.904 7.287 13.712C7.095 13.52 6.99934 13.2827 7 13C7 12.7167 7.096 12.479 7.288 12.287C7.48 12.095 7.71734 11.9993 8 12C8.28334 12 8.521 12.096 8.713 12.288C8.905 12.48 9.00067 12.7173 9 13C9 13.2833 8.904 13.521 8.712 13.713C8.52 13.905 8.28267 14.0007 8 14ZM12 14C11.7167 14 11.479 13.904 11.287 13.712C11.095 13.52 10.9993 13.2827 11 13C11 12.7167 11.096 12.479 11.288 12.287C11.48 12.095 11.7173 11.9993 12 12C12.2833 12 12.521 12.096 12.713 12.288C12.905 12.48 13.0007 12.7173 13 13C13 13.2833 12.904 13.521 12.712 13.713C12.52 13.905 12.2827 14.0007 12 14ZM16 14C15.7167 14 15.479 13.904 15.287 13.712C15.095 13.52 14.9993 13.2827 15 13C15 12.7167 15.096 12.479 15.288 12.287C15.48 12.095 15.7173 11.9993 16 12C16.2833 12 16.521 12.096 16.713 12.288C16.905 12.48 17.0007 12.7173 17 13C17 13.2833 16.904 13.521 16.712 13.713C16.52 13.905 16.2827 14.0007 16 14ZM5 22C4.45 22 3.979 21.804 3.587 21.412C3.195 21.02 2.99934 20.5493 3 20V6C3 5.45 3.196 4.979 3.588 4.587C3.98 4.195 4.45067 3.99933 5 4H6V2H8V4H16V2H18V4H19C19.55 4 20.021 4.196 20.413 4.588C20.805 4.98 21.0007 5.45067 21 6V20C21 20.55 20.804 21.021 20.412 21.413C20.02 21.805 19.5493 22.0007 19 22H5ZM5 20H19V10H5V20Z" fill="#091F59"></path>
                                    </svg>
                                </span>
                                <p class="date p-medium mb-0">
                                    {{ $item->created_at ? $item->created_at->format('l, j F Y') : 'Tanggal tidak tersedia' }}
                                </p>
                            </div>
                        </div>
                        <hr>

                        <!-- Informasi Detail -->
                        <div>
                            <div class="d-flex flex-column gap-18px">
                                <div class="gy-5 row">
                                    <div class="col-md-6 col-sm-12">
                                        <div class="card-info r-4">
                                            <div>
                                                <h5 class="fw-medium">Jenis</h5>
                                                <ul>
                                                    <li>Ekspresi Budaya Tradisional</li>
                                                </ul>
                                            </div>
                                            <div>
                                                <h5 class="fw-medium">Status</h5>
                                                <ul>
                                                    <li>{{ $item->status ?? 'Belum Divalidasi' }}</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="card-info r-4">
                                            <div>
                                                <h5 class="fw-medium">Daerah Asal</h5>
                                                <ul>
                                                    <li style="background-color: #091F59; color: white; padding: 8px 12px; border-radius: 6px; display: inline-block;">{{ $item->daerah_asal ?? 'Tidak tersedia' }}</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="gy-5 row">
                                    <div class="col-md-6 col-sm-12">
                                        <div class="card-info r-4">
                                            <h5 class="fw-medium">Nama KI Komunal</h5>
                                            <ul>
                                                <li>{{ $item->nama_ki_komunal ?? 'Tidak tersedia' }}</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="card-info r-4">
                                            <h5 class="fw-medium">Komunitas Asal</h5>
                                            <ul>
                                                <li>{{ $item->komunitas_asal ?? 'Tidak tersedia' }}</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                        </div>

                        <!-- Detail Deskripsi -->
                        @if($item->deskripsi)
                            <div id="article-detail">
                                <h4>Detail Deskripsi</h4>
                                <div>
                                    <p>{!! nl2br(e($item->deskripsi)) !!}</p>
                                </div>
                                <hr>
                            </div>
                        @endif

                        <!-- Isi Konten -->
                        @if($item->isi)
                            <div id="article-detail">
                                <h4>Konten Lengkap</h4>
                                <div>
                                    <p>{!! nl2br(e($item->isi)) !!}</p>
                                </div>
                                <hr>
                            </div>
                        @endif

                        <!-- Link Resource -->
                        @if($item->link_resource)
                            <div id="link-section">
                                <h4>Link Resource</h4>
                                <div class="row">
                                    @if(is_array($item->link_resource))
                                        @foreach($item->link_resource as $idx => $link)
                                            @if(!empty($link))
                                                <div class="col-12 mb-3">
                                                    <div class="link-card">
                                                        <div class="link-icon">
                                                            <i class="fas fa-external-link-alt"></i>
                                                        </div>
                                                        <div class="link-content">
                                                            <a href="{{ $link }}" target="_blank" class="link-url">
                                                                {{ $link }}
                                                            </a>
                                                            <small class="text-muted">Link eksternal</small>
                                                        </div>
                                                        <div class="link-action">
                                                            <a href="{{ $link }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-external-link-alt me-1"></i>
                                                                Buka
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    @elseif(is_string($item->link_resource) && !empty($item->link_resource))
                                        @php
                                            $links = preg_split('/\r?\n/', $item->link_resource);
                                            $links = array_filter(array_map('trim', $links));
                                        @endphp
                                        @foreach($links as $link)
                                            @if(!empty($link))
                                                <div class="col-12 mb-3">
                                                    <div class="link-card">
                                                        <div class="link-icon">
                                                            <i class="fas fa-external-link-alt"></i>
                                                        </div>
                                                        <div class="link-content">
                                                            <a href="{{ $link }}" target="_blank" class="link-url">
                                                                {{ $link }}
                                                            </a>
                                                            <small class="text-muted">Link eksternal</small>
                                                        </div>
                                                        <div class="link-action">
                                                            <a href="{{ $link }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-external-link-alt me-1"></i>
                                                                Buka
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    @endif
                                </div>
                                <hr>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Back Button -->
    <div class="text-center mt-5 mb-5">
        <a href="{{ route('list.ebtlist') }}" class="btn btn-outline-primary btn-lg">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali ke Daftar EBT
        </a>
    </div>

@else
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="alert alert-warning text-center p-5">
                <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                <h4 class="mb-3">Data Tidak Ditemukan</h4>
                <p class="mb-4">Data EBT yang Anda cari tidak tersedia atau telah dihapus.</p>
                <a href="{{ route('list.ebtlist') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
@endif

<!-- Modal untuk preview media -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="previewModalLabel">Preview Media</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div id="modalContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@section('styles')
<style>
    /* Hero Section */
    .h-img-detail {
        height: 400px;
        position: relative;
        overflow: hidden;
    }
    
    .detail-listing-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .detail-section {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0,0,0,0.7));
        padding: 2rem 0;
    }
    
    .pt-text-detail {
        padding-top: 2rem;
    }
    
    .gap-24px { gap: 1.5rem; }
    .gap-30px { gap: 1.875rem; }
    .gap-12px { gap: 0.75rem; }
    .gap-18px { gap: 1.125rem; }
    .gap-8px { gap: 0.5rem; }
    
    .py-32px { padding-top: 2rem; padding-bottom: 2rem; }
    .px-18px { padding-left: 1.125rem; padding-right: 1.125rem; }
    
    /* Badges */
    .p-mark {
        padding: 0.25rem 0.75rem;
        border-radius: 0.25rem;
        font-size: 0.875rem;
        font-weight: 500;
    }
    
    .bg-yellow { background-color: #FECD08; }
    .bg-dblue { background-color: #091F59; }
    .color-dblue { color: #091F59; }
    .p-color { color: #6c757d; }
    
    /* Cards */
    .card-info {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 0.5rem;
        border: 1px solid #dee2e6;
    }
    
    .card-info h5 {
        color: #091F59;
        margin-bottom: 1rem;
    }
    
    .card-info ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .card-info li {
        padding: 0.25rem 0;
        border-bottom: 1px solid #e9ecef;
    }
    
    .card-info li:last-child {
        border-bottom: none;
    }
    
    /* Gallery */
    .img-detail-gallery {
        width: 100%;
        height: 200px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .img-detail-gallery:hover {
        transform: scale(1.05);
    }
    
    /* Map */
    .leaflet-detail-map {
        height: 300px;
        border-radius: 0.5rem;
        overflow: hidden;
    }
    
    /* Info KIK */
    .border-kik {
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
        overflow: hidden;
    }
    
    .title-aside {
        background: #091F59;
        color: white;
        padding: 1rem;
    }
    
    .color-secondary {
        color: #6c757d;
    }
    
    .p-info {
        padding: 1rem;
        transition: background-color 0.3s ease;
    }
    
    .p-info:hover {
        background-color: #f8f9fa;
    }
    
    .info-kik {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 0.5rem;
    }
    
    .p-large { font-size: 1.125rem; }
    .p-medium { font-size: 1rem; }
    .p-small { font-size: 0.875rem; }
    
    .r-4 { border-radius: 0.25rem; }
    .r-8 { border-radius: 0.5rem; }
    
    /* Media Section */
    .media-card {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .media-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .media-image-container {
        position: relative;
        overflow: hidden;
        height: 200px;
    }
    
    .media-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    
    .media-image:hover {
        transform: scale(1.05);
    }
    
    .media-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .media-image-container:hover .media-overlay {
        opacity: 1;
    }
    
    .media-overlay i {
        color: white;
        font-size: 2rem;
    }
    
    .media-video-container {
        height: 200px;
        overflow: hidden;
    }
    
    .media-video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .media-info {
        padding: 1rem;
    }
    
    .media-name {
        font-weight: 500;
        margin-bottom: 0.25rem;
        word-break: break-word;
    }
    
    .media-placeholder {
        height: 200px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
        padding: 1rem;
        text-align: center;
    }
    
    /* Link Section */
    .link-card {
        display: flex;
        align-items: center;
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
        padding: 1rem;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .link-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .link-icon {
        width: 50px;
        height: 50px;
        background: #091F59;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        flex-shrink: 0;
    }
    
    .link-icon i {
        color: white;
        font-size: 1.25rem;
    }
    
    .link-content {
        flex: 1;
        min-width: 0;
    }
    
    .link-url {
        color: #091F59;
        text-decoration: none;
        font-weight: 500;
        word-break: break-all;
        display: block;
        margin-bottom: 0.25rem;
    }
    
    .link-url:hover {
        color: #0056b3;
        text-decoration: underline;
    }
    
    .link-action {
        margin-left: 1rem;
        flex-shrink: 0;
    }
    
    /* Responsive */
    @media (max-width: 991.98px) {
        .flex-column-reverse {
            flex-direction: column-reverse !important;
        }
        
        .h-img-detail {
            height: 300px;
        }
        
        .link-card {
            flex-direction: column;
            text-align: center;
        }
        
        .link-icon {
            margin-right: 0;
            margin-bottom: 1rem;
        }
        
        .link-action {
            margin-left: 0;
            margin-top: 1rem;
        }
    }
    
    /* Modal */
    .modal-content {
        border-radius: 15px;
    }
    
    .modal-header {
        border-bottom: 1px solid #dee2e6;
    }
    
    .modal-footer {
        border-top: 1px solid #dee2e6;
    }
    
    /* Button */
    .btn-outline-primary {
        border-width: 2px;
        border-radius: 25px;
        padding: 0.75rem 2rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn-outline-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle modal content loading
    const previewModal = document.getElementById('previewModal');
    if (previewModal) {
        previewModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const mediaType = button.getAttribute('data-media-type');
            const mediaSrc = button.getAttribute('data-media-src');
            const modalContent = document.getElementById('modalContent');
            
            if (mediaType === 'image') {
                modalContent.innerHTML = `<img src="${mediaSrc}" class="img-fluid" alt="Preview">`;
            } else if (mediaType === 'video') {
                modalContent.innerHTML = `
                    <video controls class="img-fluid">
                        <source src="${mediaSrc}" type="video/mp4">
                        Browser Anda tidak mendukung tag video.
                    </video>
                `;
            }
        });
        
        // Clear modal content when hidden
        previewModal.addEventListener('hidden.bs.modal', function () {
            document.getElementById('modalContent').innerHTML = '';
        });
    }
});
</script>
@endsection

@endsection