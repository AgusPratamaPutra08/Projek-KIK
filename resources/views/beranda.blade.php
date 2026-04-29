@extends('user.app')

@section('title', 'Beranda - Jelajah KI Sulsel')

@section('styles')
<style>
    :root {
        --primary-blue: #1e40af;
        --light-blue: #3b82f6;
        --dark-blue: #1e3a8a;
        --light-gray: #f8fafc;
        --medium-gray: #64748b;
        --dark-gray: #334155;
        --white: #ffffff;
        --black: #0f172a;
    }

    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
        color: white;
        padding: 60px 0 30px;
        margin-top: 70px;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        opacity: 0.1;
        z-index: 0;
    }

    .hero-content {
        position: relative;
        z-index: 1;
        text-align: center;
    }

    .hero-title {
        font-size: 6rem;
        font-weight: 700;
        margin-bottom: 1.2rem;
        line-height: 1.2;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .hero-subtitle {
        font-size: 1.1rem;
        margin-bottom: 2rem;
        opacity: 0.9;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Featured Section */
    .featured-section {
        background: var(--light-gray);
        padding: 80px 0;
    }

    .section-title {
        text-align: center;
        color: var(--black);
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 3rem;
        position: relative;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: var(--primary-blue);
        border-radius: 2px;
    }

    .featured-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
        margin-top: 50px;
    }

    .featured-card {
        background: var(--white);
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
    }

    .featured-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }

    .featured-image {
        height: 200px;
        background: var(--light-gray);
        overflow: hidden;
        position: relative;
    }

    .featured-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .featured-card:hover .featured-image img {
        transform: scale(1.05);
    }

    .featured-content {
        padding: 25px;
    }

    .featured-title {
        color: var(--black);
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 15px;
        line-height: 1.4;
    }

    .featured-description {
        color: var(--medium-gray);
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .featured-btn {
        background: var(--primary-blue);
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: 500;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .featured-btn:hover {
        background: var(--dark-blue);
        color: white;
        text-decoration: none;
    }

    /* Services Section */
    .services-section {
        background: var(--white);
        padding: 80px 0;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 40px;
        margin-top: 50px;
    }

    /* Statistics Section */
    .statistics-section {
        background: #1e293b;
        padding: 100px 0;
        color: white;
        position: relative;
    }

    .statistics-section .container {
        position: relative;
        z-index: 2;
    }

    .stats-header {
        text-align: center;
        margin-bottom: 60px;
    }

    .stats-title {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 16px;
        color: white;
    }

    .stats-subtitle {
        font-size: 1.1rem;
        color: #94a3b8;
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 30px;
        margin-bottom: 60px;
    }

    .stat-card {
        background: #334155;
        border: 1px solid #475569;
        border-radius: 12px;
        padding: 40px 30px;
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        background: #475569;
        border-color: #64748b;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    .stat-icon {
        font-size: 3rem;
        margin-bottom: 20px;
        display: block;
        color: #60a5fa;
    }

    .stat-card:hover .stat-icon {
        color: #93c5fd;
    }

    .stat-content {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: #60a5fa;
        line-height: 1;
        margin-bottom: 8px;
    }

    .stat-label {
        font-size: 1.1rem;
        font-weight: 600;
        color: white;
        margin-bottom: 4px;
    }

    .stat-description {
        font-size: 0.9rem;
        color: #cbd5e1;
        line-height: 1.4;
    }

    .stats-summary {
        text-align: center;
        margin-top: 60px;
        padding: 40px;
        background: #334155;
        border-radius: 12px;
        border: 1px solid #475569;
    }

    .total-stat {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }

    .total-number {
        font-size: 3.5rem;
        font-weight: 800;
        color: #60a5fa;
        line-height: 1;
    }

    .total-label {
        font-size: 1.2rem;
        font-weight: 600;
        color: #e2e8f0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .statistics-section {
            padding: 80px 0;
        }
        
        .stats-title {
            font-size: 2.5rem;
        }
        
        .stats-subtitle {
            font-size: 1rem;
        }
        
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        
        .stat-card {
            padding: 30px 20px;
        }
        
        .stat-icon {
            font-size: 2.5rem;
        }
        
        .stat-number {
            font-size: 2.2rem;
        }
        
        .stat-label {
            font-size: 1rem;
        }
        
        .total-number {
            font-size: 3rem;
        }
        
        .total-label {
            font-size: 1rem;
        }
    }

    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .stat-card {
            padding: 25px 20px;
        }
        
        .stat-icon {
            font-size: 2rem;
        }
        
        .stat-number {
            font-size: 1.8rem;
        }
        
        .total-number {
            font-size: 2.5rem;
        }
    }

    /* Map Section Styles */
    .map-section {
        background: var(--light-gray);
        padding: 0 0 80px 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        position: relative;
        overflow: hidden;
        min-height: 600px;
    }

    .map-container {
        width: 50%;
        min-height: 400px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
        z-index: 1;
    }

    .map-background {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        opacity: 0;
        transition: opacity 1.0s ease-in-out, visibility 0.3s ease-in-out;
        z-index: 0;
        visibility: hidden;
        will-change: opacity, visibility;
    }

    .map-background.active {
        opacity: 0.08;
        visibility: visible;
    }

    .map-background.fade-out {
        opacity: 0;
        visibility: visible;
    }

    .map-background.loaded {
        visibility: visible;
    }

    /* Loading state for map section */
    .map-section.loading {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    }

    .map-section.loading::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 40px;
        height: 40px;
        border: 3px solid #e2e8f0;
        border-top: 3px solid #1e40af;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        z-index: 2;
    }

    @keyframes spin {
        0% { transform: translate(-50%, -50%) rotate(0deg); }
        100% { transform: translate(-50%, -50%) rotate(360deg); }
    }

    .map-background::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(30, 64, 175, 0.05) 0%, rgba(59, 130, 246, 0.02) 100%);
        pointer-events: none;
    }

    .map-wrapper {
        width: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-left: auto;
        margin-right: auto;
        max-width: 855px;
        position: relative;
        background: none;
        border: none;
        border-radius: 0;
        box-shadow: none;
        padding: 0;
        z-index: 1;
    }

    .map-wrapper svg {
        width: 50%;
        height: auto;
        max-width: 50%;
        display: block;
        margin: 0 auto;
    }

    .map-wrapper svg path {
        fill: #e2e8f0;
        stroke: #FFD700;
        stroke-width: 1.5;
        transition: fill 0.3s ease, stroke 0.3s ease;
        cursor: pointer;
    }

    .map-wrapper svg path:hover {
        fill: #dbeafe;
        stroke: #FFD700;
        stroke-width: 2;
    }

    .map-wrapper svg g {
        cursor: pointer;
    }

    /* Kabupaten Alert Styles */
    .kabupaten-alert {
        position: absolute;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        color: white;
        border-radius: 12px;
        padding: 0;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        z-index: 1000;
        display: none;
        min-width: 200px;
        max-width: 300px;
        animation: slideDown 0.3s ease-out;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateX(-50%) translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
    }

    .alert-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        gap: 12px;
    }

    .alert-content h4 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
        color: white;
        text-align: center;
        flex: 1;
    }

    .alert-actions {
        display: flex;
        gap: 8px;
        margin-top: 8px;
    }

    .view-data-btn {
        padding: 6px 12px;
        border: none;
        background: #007bff;
        color: white;
        border-radius: 4px;
        cursor: pointer;
        font-size: 0.8rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .view-data-btn:hover {
        background: #0056b3;
        transform: translateY(-1px);
    }

    .close-btn {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        cursor: pointer;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .close-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.1);
    }

    .close-btn i {
        font-size: 0.8rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .kabupaten-alert {
            top: 10px;
            min-width: 180px;
            max-width: 250px;
        }

        .alert-content {
            padding: 12px 16px;
        }

        .alert-content h4 {
            font-size: 1rem;
        }

        .alert-actions {
            flex-direction: column;
            gap: 6px;
        }

        .view-data-btn {
            padding: 4px 8px;
            font-size: 0.7rem;
        }

        .close-btn {
            width: 20px;
            height: 20px;
        }

        .close-btn i {
            font-size: 0.7rem;
        }
    }

    /* Responsive */
    @media (max-width: 992px) {
        .map-wrapper {
            max-width: 100vw;
        }
        .map-container {
            width: 80%;
            min-height: 350px;
        }
        .map-section {
            min-height: 500px;
        }
    }

    @media (max-width: 768px) {
        .map-container {
            width: 90%;
            min-height: 300px;
        }
        .map-section {
            min-height: 450px;
        }
    }

    @media (max-width: 480px) {
        .map-container {
            width: 95%;
            min-height: 250px;
        }
        .map-section {
            min-height: 400px;
        }
    }

    /* Hover Tooltip Styles */
    .hover-tooltip {
        position: absolute;
        z-index: 1001;
        pointer-events: none;
        animation: fadeIn 0.2s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(5px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .hover-tooltip div {
        background: rgb(255, 200, 0);
        color: white;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 0.9rem;
        font-weight: 600;
        white-space: nowrap;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        border: 1px solid rgba(255,255,255,0.2);
        backdrop-filter: blur(4px);
    }

    .summary-cards {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        justify-content: center;
        margin-top: 10px;
    }
    .mini-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-width: 48px;
        padding: 6px 8px;
        border-radius: 6px;
        background: #f5f5f5;
        box-shadow: 0 1px 3px rgba(0,0,0,0.07);
        font-size: 0.85em;
        font-weight: 500;
    }
    .mini-label {
        font-size: 0.75em;
        color: #666;
    }
    .mini-value {
        font-size: 1.1em;
        font-weight: bold;
        color: #222;
    }
    .mini-ebt { background: #e3f0ff; color: #0d6efd; }
    .mini-pt { background: #e6f7e6; color: #198754; }
    .mini-ig { background: #e6f4fa; color: #0dcaf0; }
    .mini-sdg { background: #fffbe6; color: #ffc107; }
    .mini-pig { background: #fdeaea; color: #dc3545; }
    .mini-ia { background: #f0f0f0; color: #6c757d; }
    @media (max-width: 500px) {
        .summary-cards { gap: 3px; }
        .mini-card { min-width: 38px; padding: 4px 4px; font-size: 0.75em; }
    }

    .summary-cards-vertical {
        display: flex;
        flex-direction: column;
        gap: 6px;
        width: 100%;
    }
    .mini-card-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-radius: 8px;
        padding: 8px 14px 8px 12px;
        font-size: 1em;
        font-weight: 500;
        box-shadow: 0 1px 3px rgba(0,0,0,0.07);
        background: #f5f5f5;
        min-width: 0;
    }
    .mini-label {
        font-size: 0.97em;
        color: #333;
        margin-right: 4px;
    }
    .mini-value {
        font-size: 1.1em;
        font-weight: bold;
        color: #222;
    }
    .mini-icon {
        font-size: 1.2em;
        margin-left: 10px;
        opacity: 0.8;
    }
    .mini-ebt { background: #e3f0ff; color: #0d6efd; }
    .mini-pt { background: #e6f7e6; color: #198754; }
    .mini-ig { background: #e6f4fa; color: #0dcaf0; }
    .mini-sdg { background: #fffbe6; color: #ffc107; }
    .mini-pig { background: #fdeaea; color: #dc3545; }
    .mini-ia { background: #f0f0f0; color: #6c757d; }
    .mini-ebt .mini-icon { color: #0d6efd; }
    .mini-pt .mini-icon { color: #198754; }
    .mini-ig .mini-icon { color: #0dcaf0; }
    .mini-sdg .mini-icon { color: #ffc107; }
    .mini-pig .mini-icon { color: #dc3545; }
    .mini-ia .mini-icon { color: #6c757d; }
    @media (max-width: 500px) {
        .mini-card-row { font-size: 0.92em; padding: 6px 8px 6px 8px; }
    }
</style>
@endsection

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title"> Jelajah KI Sulsel</h1>
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <section class="map-section">
        
        <div class="container" style="position: relative; z-index: 1;">
            <form method="GET" action="{{ url('/search') }}">
                <div class="bg-dblue p-searchbar-home r-8 mx-auto" style="background: #1e40af; border-radius: 8px; padding: 24px; margin: 32px; max-width: 50%;">
                    <div class="input-group gap-18px bg-dblue" style="gap: 18px; background: #1e40af;">
                        <input placeholder="Cari KIK..." aria-label="Search..." aria-describedby="button-addon2" name="q" id="search" class="input-search r-4 form-control" style="border-radius: 4px;" value="{{ request('q') }}" required>
                        <button type="submit" id="button-addon2" class="bg-white px-4 r-4 btn btn-outline-secondary" style="z-index: 1; border-radius: 4px;">
                            <span class="svg-icon svg-icon-2x svg-icon-lg-2x me-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none" class="mh-50px"><path d="M9.5 16.0742C7.68333 16.0742 6.146 15.4449 4.888 14.1862C3.63 12.9276 3.00067 11.3902 3 9.57422C3 7.75755 3.62933 6.22022 4.888 4.96222C6.14667 3.70422 7.684 3.07489 9.5 3.07422C11.3167 3.07422 12.854 3.70355 14.112 4.96222C15.37 6.22089 15.9993 7.75822 16 9.57422C16 10.3076 15.8833 10.9992 15.65 11.6492C15.4167 12.2992 15.1 12.8742 14.7 13.3742L20.3 18.9742C20.4833 19.1576 20.575 19.3909 20.575 19.6742C20.575 19.9576 20.4833 20.1909 20.3 20.3742C20.1167 20.5576 19.8833 20.6492 19.6 20.6492C19.3167 20.6492 19.0833 20.5576 18.9 20.3742L13.3 14.7742C12.8 15.1742 12.225 15.4909 11.575 15.7242C10.925 15.9576 10.2333 16.0742 9.5 16.0742ZM9.5 14.0742C10.75 14.0742 11.8127 13.6366 12.688 12.7612C13.5633 11.8859 14.0007 10.8236 14 9.57422C14 8.32422 13.5623 7.26155 12.687 6.38622C11.8117 5.51089 10.7493 5.07355 9.5 5.07422C8.25 5.07422 7.18733 5.51189 6.312 6.38722C5.43667 7.26255 4.99933 8.32489 5 9.57422C5 10.8242 5.43767 11.8869 6.313 12.7622C7.18833 13.6376 8.25067 14.0749 9.5 14.0742Z" fill="#091F59"></path></svg>
                            </span>
                        </button>
                    </div>
                </div>
            </form>
            <div class="map-container">
                <div class="map-wrapper">
                    @include('partials.sulsel-map')
                </div> 
            </div>
        </div>
    </section>

    <!-- Featured Section -->

<section class="featured-section-pengayoman" style="background: #1e40af;">
    <div class="container d-flex flex-column align-items-center justify-content-center" style="text-align: center;">
        <h2 class="section-title-pengayoman" style="color: #fff; text-align: center;">Panduan Kekayaan Intelektual Komunal dan Indikasi Geografis</h2>
        <div class="featured-grid-pengayoman">
            <div class="featured-item-pengayoman" style="background: #fff; color: #1e40af; margin: 0 16px;">
                <div class="featured-glow-pengayoman"></div>
                <a href="{{ route('list.ebtlist') }}">
                    <div class="icon-circle-pengayoman animated-pulse" style="background: #1e40af; color: #fff;">
                        <i class="fas fa-cubes"></i>
                    </div>
                    <h3 class="item-title-pengayoman" style="color: #1e40af;">KEKAYAAN<br>INTELEKTUAL<br>KOMUNAL</h3>
                </a>
                <a href="{{ asset('storage/pdf/Modul Kekayaan Intelektual Bidang KIK.pdf') }}" class="btn btn-pengayoman" style="background: #1e40af; color: #fff; border: 1.5px solid #1e40af;" target="_blank" download>
                    <i class="fas fa-download me-1"></i> Unduh Panduan Permohonan
                </a>
            </div>
            <div class="featured-item-pengayoman" style="background: #fff; color: #1e40af; margin: 0 16px;">
                <div class="featured-glow-pengayoman"></div>
                <a href="{{ route('list.iglist') }}">
                    <div class="icon-circle-pengayoman animated-pulse" style="background: #1e40af; color: #fff;">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3 class="item-title-pengayoman" style="color: #1e40af;">INDIKASI<br>GEOGRAFIS</h3>
                </a>
                <a href="{{ asset('storage/pdf/Panduan Permohonan Indikasi Geografis.pdf') }}" class="btn btn-pengayoman" style="background: #1e40af; color: #fff; border: 1.5px solid #1e40af;" target="_blank" download>
                    <i class="fas fa-download me-1"></i> Unduh Panduan Permohonan
                </a>
            </div>
        </div>
    </div>
</section>

<style>
/* Pengayoman Featured Section - Centered and Blue/White Theme */
.featured-section-pengayoman {
    background: rgb(0 87 146 / 95%);
    padding: 80px 0 60px 0;
    position: relative;
    overflow: hidden;
    text-align: center;
}
.section-title-pengayoman {
    text-align: center;
    color: #fff !important;
    font-size: 2.7rem;
    font-weight: 900;
    margin-bottom: 2.0rem;
    letter-spacing: 1.5px;
    position: relative;
    z-index: 2;
    text-shadow: 0 4px 16px rgba(0,87,146,0.10);
}
.section-title-pengayoman::after {
    content: '';
    display: block;
    margin: 18px auto 0 auto;
    width: 90px;
    height: 5px;
    border-radius: 3px;
    background: #fff;
    box-shadow: 0 2px 10px #fff4;
}
.featured-grid-pengayoman {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    margin: 0 auto;
    margin-top: 10px;
    position: relative;
    z-index: 2;
    min-height: 320px;
    gap: 32px;
}
.featured-item-pengayoman {
    background: #fff;
    border-radius: 22px;
    box-shadow: 0 8px 32px 0 rgba(0,87,146,0.10), 0 1.5px 6px 0 rgba(0,87,146,0.04);
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 35px 20px 28px 20px;
    position: relative;
    overflow: hidden;
    transition: transform 0.25s cubic-bezier(.4,2,.6,1), box-shadow 0.25s;
    border: 2px solid rgb(0 87 146 / 10%);
    color: rgb(0 87 146 / 95%);
    min-height: 280px;
    justify-content: space-between;
}
.featured-item-pengayoman:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 16px 40px 0 #00579244, 0 2px 8px 0 #00579222;
    border-color: rgb(0 87 146 / 95%);
}
.icon-circle-pengayoman {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    margin: 0 auto 18px auto;
    box-shadow: 0 4px 18px #00579233;
    border: 3px solid rgb(0 87 146 / 95%);
    background: rgb(0 87 146 / 95%);
    color: #fff;
    transition: box-shadow 0.3s, transform 0.3s;
    position: relative;
    z-index: 2;
}
.animated-pulse {
    animation: pengayoman-pulse 1.5s infinite alternate;
}
@keyframes pengayoman-pulse {
    0% { box-shadow: 0 0 0 0 #00579255, 0 4px 18px #00579233; transform: scale(1);}
    100% { box-shadow: 0 0 0 16px #00579211, 0 4px 18px #00579233; transform: scale(1.08);}
}
.item-title-pengayoman {
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 15px;
    color: rgb(0 87 146 / 95%);
    letter-spacing: 1px;
    text-transform: uppercase;
    line-height: 1.3;
}
.featured-desc-pengayoman {
    color: rgb(0 87 146 / 95%);
    font-size: 1rem;
    margin-bottom: 22px;
    min-height: 70px;
}
.btn-pengayoman {
    background: rgb(0 87 146 / 95%);
    color: #fff;
    border: 1.5px solid rgb(0 87 146 / 95%);
    font-weight: 600;
    border-radius: 8px;
    padding: 7px 16px;
    font-size: 0.9rem;
    transition: background 0.2s, color 0.2s, box-shadow 0.2s;
    box-shadow: 0 2px 8px #00579222;
}
.btn-pengayoman:hover, .btn-pengayoman:focus {
    background: #fff;
    color: rgb(0 87 146 / 95%);
    box-shadow: 0 4px 16px #00579244;
    border-color: rgb(0 87 146 / 95%);
}
@media (max-width: 768px) {
    .featured-section-pengayoman {
        padding: 60px 0 40px 0;
    }
    .section-title-pengayoman {
        font-size: 2rem;
    }
    .featured-grid-pengayoman {
        min-height: 0;
    }
}
@media (max-width: 480px) {
    .featured-grid-pengayoman {
        flex-direction: column;
    }
}
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Statistics Section -->
    <section class="statistics-section">
        <div class="container">
            <div class="stats-header">
                <h2 class="stats-title">Statistik Kekayaan Intelektual Sulawesi Selatan</h2>
                <p class="stats-subtitle">Data terbaru kekayaan intelektual komunal di Sulawesi Selatan</p>
            </div>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-theater-masks"></i></div>
                    <div class="stat-content">
                        <div class="stat-number">{{ number_format($ebtCount-1) }}+</div>
                        <div class="stat-label">Ekspresi Budaya Tradisional</div>
                        <div class="stat-description">Warisan budaya yang dilindungi</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-book-open"></i></div>
                    <div class="stat-content">
                        <div class="stat-number">{{ number_format($ptCount-1) }}+</div>
                        <div class="stat-label">Pengetahuan Tradisional</div>
                        <div class="stat-description">Kearifan lokal turun temurun</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-certificate"></i></div>
                    <div class="stat-content">
                        <div class="stat-number">{{ number_format($igCount-1) }}+</div>
                        <div class="stat-label">Indikasi Geografis</div>
                        <div class="stat-description">Produk unggulan daerah</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-dna"></i></div>
                    <div class="stat-content">
                        <div class="stat-number">{{ number_format($sdgCount-1) }}+</div>
                        <div class="stat-label">Sumber Daya Genetik</div>
                        <div class="stat-description">Keanekaragaman hayati</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-map-marked-alt"></i></div>
                    <div class="stat-content">
                        <div class="stat-number">{{ number_format($pigCount) }}+</div>
                        <div class="stat-label">Potensi Indikasi Geografis</div>
                        <div class="stat-description">Potensi produk unggulan daerah</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-lightbulb"></i></div>
                    <div class="stat-content">
                        <div class="stat-number">{{ number_format($iaCount) }}+</div>
                        <div class="stat-label">Indikasi Asal</div>
                        <div class="stat-description">Penanda asal produk khas</div>
                    </div>
                </div>
            </div>
            <div class="stats-summary">
                <div class="total-stat">
                    <div class="total-number">{{ number_format($kiktotal) }}+</div>
                    <div class="total-label">Total Kekayaan Intelektual Komunal Sulawesi Selatan</div>
                </div>
            </div>
        </div>
    </section>

    @if(isset($beritaList) && count($beritaList) > 0)
<!-- Popup Modal Berita Terbaru -->
<div id="beritaPopupModal" class="berita-popup-modal" style="display:none;">
    <div class="berita-popup-modal-overlay"></div>
    <div class="berita-popup-modal-content">
        <button class="berita-popup-close" onclick="closeBeritaPopupModal()">&times;</button>
        <div id="beritaPopupContent"></div>
    </div>
</div>
<script>
    var beritaList = @json($beritaList);
    var beritaPopupIndex = 0;
    function renderBeritaPopup(idx) {
        var container = document.getElementById('beritaPopupContent');
        if (!container || !beritaList[idx]) return;
        var berita = beritaList[idx];
        var html = '';
        if (berita.gambar) {
            var ext = berita.gambar.split('.').pop().toLowerCase();
            if (["mp4","mov","avi","webm","mkv"].includes(ext)) {
                html += '<video src="'+(berita.gambar.startsWith('http') ? berita.gambar : '/storage/'+berita.gambar)+'" style="width:100%;max-width:320px;border-radius:10px;margin-bottom:18px;object-fit:cover;" autoplay muted controls loop></video>';
            } else {
                html += '<img src="'+(berita.gambar.startsWith('http') ? berita.gambar : '/storage/'+berita.gambar)+'" alt="Gambar Berita" style="width:100%;max-width:320px;border-radius:10px;margin-bottom:18px;object-fit:cover;">';
            }
        }
        html += '<div style="font-size:0.98rem;color:#64748b;margin-bottom:6px;">'+moment(berita.tanggal_berita).format('D MMMM YYYY')+'</div>';
        html += '<div style="font-size:1.08rem;font-weight:600;margin-bottom:10px;color:#1e40af;line-height:1.4;">'+berita.deskripsi+'</div>';
        html += '<div style="margin-bottom:14px;color:#334155;font-size:0.97rem;">'+(berita.isi.length > 200 ? berita.isi.substring(0,200)+'...' : berita.isi)+'</div>';
        if (berita.link_resource) {
            html += '<a href="'+berita.link_resource+'" target="_blank" class="btn btn-primary" style="background:#1e40af;color:#fff;border-radius:6px;padding:7px 18px;font-weight:600;text-decoration:none;">Baca Selengkapnya</a>';
        }
        container.innerHTML = html;
    }
    function closeBeritaPopupModal() {
        beritaPopupIndex++;
        if (beritaPopupIndex < beritaList.length) {
            renderBeritaPopup(beritaPopupIndex);
        } else {
            document.getElementById('beritaPopupModal').style.display = 'none';
            document.body.classList.remove('modal-open');
        }
    }
    window.addEventListener('DOMContentLoaded', function() {
        var modal = document.getElementById('beritaPopupModal');
        if(modal && beritaList.length > 0) {
            renderBeritaPopup(0);
            modal.style.display = 'flex';
            document.body.classList.add('modal-open');
        }
    });
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<style>
.berita-popup-modal {
    position: fixed;
    z-index: 9999;
    left: 0; top: 0; right: 0; bottom: 0;
    width: 100vw; height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.3s;
}
.berita-popup-modal-overlay {
    position: fixed;
    left: 0; top: 0; right: 0; bottom: 0;
    width: 100vw; height: 100vh;
    background: rgba(30, 40, 60, 0.45);
    z-index: 1;
    pointer-events: none;
}
.berita-popup-modal-content {
    position: relative;
    z-index: 2;
    background: #fff;
    border-radius: 16px;
    width: 100%;
    max-width: 400px;
    min-width: 320px;
    min-height: 320px;
    max-height: 90vh;
    padding: 24px 20px;
    box-shadow: 0 8px 32px rgba(30,64,175,0.13);
    animation: popupFadeIn 0.4s;
    margin: auto;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    align-items: center;
    overflow: hidden;
}
#beritaPopupContent {
    width: 100%;
    flex: 1 1 auto;
    overflow-y: auto;
    max-height: calc(90vh - 60px);
}
@keyframes popupFadeIn {
    from { opacity: 0; transform: translateY(40px) scale(0.98); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}
.berita-popup-close {
    position: absolute;
    top: 14px; right: 18px;
    background: none;
    border: none;
    font-size: 2rem;
    color: #1e40af;
    cursor: pointer;
    z-index: 2;
    transition: color 0.2s;
}
.berita-popup-close:hover {
    color: #dc2626;
}
body.modal-open {
    overflow: hidden !important;
    touch-action: none;
    pointer-events: none;
}
body.modal-open .berita-popup-modal,
body.modal-open .berita-popup-modal * {
    pointer-events: auto !important;
}
</style>
@endif

    <style>
        /* Map Section Styles */
        .map-section {
            background: var(--light-gray);
            padding: 0 0 80px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
        }

        .map-container {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-top: 0;
        }

        .map-wrapper {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-left: auto;
            margin-right: auto;
            max-width: 855px;
            position: relative;
            background: none;
            border: none;
            border-radius: 0;
            box-shadow: none;
            padding: 0;
        }

        .map-wrapper svg {
            width: 50%;
            height: auto;
            max-width: 100%;
            display: block;
            margin: 0 auto;
        }

        .map-wrapper svg path {
            fill:rgb(0, 62, 194);
            stroke: #FFD700;
            stroke-width: 1.5;
            transition: fill 0.3s ease, stroke 0.3s ease;
            cursor: pointer;
        }

        .map-wrapper svg path:hover {
            fill: #FFD700;
            stroke:rgb(0, 62, 194);
            stroke-width: 2;
        }

        .map-wrapper svg g {
            cursor: pointer;
        }

        /* Kabupaten Alert Styles */
        .kabupaten-alert {
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            border-radius: 12px;
            padding: 0;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            display: none;
            min-width: 200px;
            max-width: 300px;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }

        .alert-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            gap: 12px;
        }

        .alert-content h4 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            text-align: center;
            flex: 1;
        }

        .alert-actions {
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }

        .view-data-btn {
            padding: 6px 12px;
            border: none;
            background: #007bff;
            color: white;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .view-data-btn:hover {
            background:rgb(55, 0, 255);
            transform: translateY(-1px);
        }

        .close-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }

        .close-btn i {
            font-size: 0.8rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .kabupaten-alert {
                top: 10px;
                min-width: 180px;
                max-width: 250px;
            }

            .alert-content {
                padding: 12px 16px;
            }

            .alert-content h4 {
                font-size: 1rem;
            }

            .alert-actions {
                flex-direction: column;
                gap: 6px;
            }

            .view-data-btn {
                padding: 4px 8px;
                font-size: 0.7rem;
            }

            .close-btn {
                width: 20px;
                height: 20px;
            }

            .close-btn i {
                font-size: 0.7rem;
            }
        }

    </style>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Enhanced search functionality
        const searchInput = document.querySelector('#search');
        const searchForm = searchInput ? searchInput.form : null;

        if (searchInput && searchForm) {
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    searchForm.submit();
                }
            });
        }

        // Smooth scroll for internal links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add loading state to search button
        if (searchForm) {
            searchForm.addEventListener('submit', function() {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (!submitBtn) return;
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mencari...';
                submitBtn.disabled = true;
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 3000);
            });
        }

        // Map click functionality - Show kabupaten name based on <g id="...">
        const mapPaths = document.querySelectorAll('.map-wrapper svg path');
        const mapGroups = document.querySelectorAll('.map-wrapper svg g');
        
        // Debounce to prevent multiple rapid clicks
        let lastClickTime = 0;
        const clickDelay = 500; // 500ms delay between clicks
        
        // Hover timeout for tooltip
        let hoverTimeout;
        let currentHoverRegion = null;
        
        // Function to show simple hover tooltip
        function showHoverTooltip(regionName, mouseEvent) {
            // Remove existing tooltip
            const existingTooltip = document.querySelector('.hover-tooltip');
            if (existingTooltip) {
                existingTooltip.remove();
            }
            
            // Create new tooltip
            const tooltip = document.createElement('div');
            tooltip.className = 'hover-tooltip';
            tooltip.innerHTML = `
                <div style="background: rgba(30, 64, 175, 0.95); color: white; padding: 8px 12px; border-radius: 6px; font-size: 0.9rem; font-weight: 600; white-space: nowrap; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border: 1px solid rgba(255,255,255,0.2);">
                    ${regionName}
                </div>
            `;
            tooltip.style.position = 'absolute';
            tooltip.style.zIndex = '1001';
            tooltip.style.pointerEvents = 'none';
            
            // Position tooltip near mouse cursor
            const mapWrapper = document.querySelector('.map-wrapper');
            const wrapperRect = mapWrapper.getBoundingClientRect();
            let x = mouseEvent.clientX - wrapperRect.left + 10;
            let y = mouseEvent.clientY - wrapperRect.top - 40;
            
            // Ensure tooltip stays within bounds
            setTimeout(() => {
                const tooltipRect = tooltip.getBoundingClientRect();
                if (x + tooltipRect.width > wrapperRect.width) {
                    x = mouseEvent.clientX - wrapperRect.left - tooltipRect.width - 10;
                }
                if (y < 0) {
                    y = mouseEvent.clientY - wrapperRect.top + 20;
                }
                tooltip.style.left = x + 'px';
                tooltip.style.top = y + 'px';
            }, 10);
            
            mapWrapper.appendChild(tooltip);
            currentHoverRegion = regionName;
        }
        
        // Function to hide hover tooltip
        function hideHoverTooltip() {
            const tooltip = document.querySelector('.hover-tooltip');
            if (tooltip) {
                tooltip.remove();
            }
            currentHoverRegion = null;
        }
        
        // Function to show kabupaten name in alert popup
        function showKabupatenName(kabupatenName, mouseEvent = null) {
            // Create or get existing alert element
            let alert = document.querySelector('.kabupaten-alert');
            if (!alert) {
                alert = document.createElement('div');
                alert.className = 'kabupaten-alert';
                alert.style.position = 'absolute';
                document.querySelector('.map-wrapper').appendChild(alert);
            }

            // Check if same kabupaten is already shown
            const currentName = alert.querySelector('h5')?.textContent;
            if (currentName === kabupatenName && alert.style.display === 'block') {
                return; // Don't show same kabupaten again
            }

            alert.innerHTML = `
                <div class="card" style="width: 20rem; margin: 0 auto; box-shadow: 0 10px 25px rgba(0,0,0,0.15); border-radius: 16px; border: none;">
                  <div class="card-body" style="padding: 1.2rem 1.5rem 1.2rem 1.5rem; position: relative;">
                    <button class="close-btn" onclick="closeKabupatenAlert()" style="position: absolute; top: 12px; right: 12px; background: rgba(30,64,175,0.12); color: #1e40af; border: none; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2;"><i class="fas fa-times"></i></button>
                    <h5 class="card-title" style="color: #1e40af; font-weight: 700;">${kabupatenName}</h5>
                    <h6 class="card-subtitle mb-2 text-muted" style="margin-bottom: 1rem;">Statistik Kekayaan Intelektual</h6>
                    <div class="summary-cards-vertical" id="summaryCounts" style="width:100%;margin-bottom:1rem;display:flex;flex-direction:column;gap:6px;"></div>
                    <a href="#" class="card-link view-data-btn" style="background: #1e40af; color: #fff; border-radius: 6px; padding: 7px 16px; font-size: 0.97em; margin-right: 8px;" onclick="viewRegionData('${kabupatenName}')"><i class='fas fa-eye me-1'></i> Lihat Data</a>
                  </div>
                </div>
            `;

            // Atur posisi card di lokasi mouse (jika mouseEvent diberikan)
            if (mouseEvent) {
                // Hitung posisi relatif terhadap map-wrapper
                const mapWrapper = document.querySelector('.map-wrapper');
                const wrapperRect = mapWrapper.getBoundingClientRect();
                let x = mouseEvent.clientX - wrapperRect.left;
                let y = mouseEvent.clientY - wrapperRect.top;
                // Offset agar card tidak menutupi kursor
                x += 16;
                y += 16;
                // Pastikan card tidak keluar dari area map-wrapper
                setTimeout(() => {
                    const alertRect = alert.getBoundingClientRect();
                    if (x + alertRect.width > wrapperRect.width) {
                        x = wrapperRect.width - alertRect.width - 10;
                    }
                    if (y + alertRect.height > wrapperRect.height) {
                        y = wrapperRect.height - alertRect.height - 10;
                    }
                    alert.style.left = x + 'px';
                    alert.style.top = y + 'px';
                }, 10);
            } else {
                // Default: tengah atas
                alert.style.left = '50%';
                alert.style.top = '20px';
                alert.style.transform = 'translateX(-50%)';
            }

            alert.style.display = 'block';

            // Fetch summary data
            fetch(`/region-data?region=${encodeURIComponent(kabupatenName)}&summary=1`)
                .then(res => res.json())
                .then(data => {
                    if (data && data.stats) {
                        const stats = data.stats;
                        document.getElementById('summaryCounts').innerHTML = `
                            <div class='mini-card-row mini-ebt'><div><span class='mini-label'>EBT</span> <span class='mini-value'>${stats.ebt}</span></div><i class="fas fa-music mini-icon"></i></div>
                            <div class='mini-card-row mini-pt'><div><span class='mini-label'>PT</span> <span class='mini-value'>${stats.pt}</span></div><i class="fas fa-brain mini-icon"></i></div>
                            <div class='mini-card-row mini-ig'><div><span class='mini-label'>IG</span> <span class='mini-value'>${stats.ig}</span></div><i class="fas fa-map-marker-alt mini-icon"></i></div>
                            <div class='mini-card-row mini-sdg'><div><span class='mini-label'>SDG</span> <span class='mini-value'>${stats.sdg}</span></div><i class="fas fa-seedling mini-icon"></i></div>
                            <div class='mini-card-row mini-pig'><div><span class='mini-label'>PIG</span> <span class='mini-value'>${stats.pig}</span></div><i class="fas fa-map mini-icon"></i></div>
                            <div class='mini-card-row mini-ia'><div><span class='mini-label'>IA</span> <span class='mini-value'>${stats.ia}</span></div><i class="fas fa-flag mini-icon"></i></div>
                        `;
                    } else {
                        document.getElementById('summaryCounts').innerHTML = '<span>Data tidak tersedia</span>';
                    }
                })
                .catch(() => {
                    document.getElementById('summaryCounts').innerHTML = '<span>Gagal memuat ringkasan</span>';
                });

            // Auto hide after 6 menit (user can also close manually)
            setTimeout(() => {
                if (alert.style.display === 'block') {
                    closeKabupatenAlert();
                }
            }, 360000);
        }

        // Add hover and click event listeners to paths
        mapPaths.forEach(path => {
            // Hover events
            path.addEventListener('mouseenter', function(e) {
                const regionName = this.parentElement.id || 'Wilayah Sulawesi Selatan';
                if (regionName !== currentHoverRegion) {
                    clearTimeout(hoverTimeout);
                    hoverTimeout = setTimeout(() => {
                        showHoverTooltip(regionName, e);
                    }, 300); // 300ms delay before showing tooltip
                }
            });
            
            path.addEventListener('mousemove', function(e) {
                if (currentHoverRegion) {
                    const regionName = this.parentElement.id || 'Wilayah Sulawesi Selatan';
                    if (regionName === currentHoverRegion) {
                        const tooltip = document.querySelector('.hover-tooltip');
                        if (tooltip) {
                            const mapWrapper = document.querySelector('.map-wrapper');
                            const wrapperRect = mapWrapper.getBoundingClientRect();
                            let x = e.clientX - wrapperRect.left + 10;
                            let y = e.clientY - wrapperRect.top - 40;
                            
                            // Ensure tooltip stays within bounds
                            const tooltipRect = tooltip.getBoundingClientRect();
                            if (x + tooltipRect.width > wrapperRect.width) {
                                x = e.clientX - wrapperRect.left - tooltipRect.width - 10;
                            }
                            if (y < 0) {
                                y = e.clientY - wrapperRect.top + 20;
                            }
                            tooltip.style.left = x + 'px';
                            tooltip.style.top = y + 'px';
                        }
                    }
                }
            });
            
            path.addEventListener('mouseleave', function() {
                clearTimeout(hoverTimeout);
                hideHoverTooltip();
            });
            
            // Click events
            path.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const now = Date.now();
                if (now - lastClickTime < clickDelay) {
                    return;
                }
                lastClickTime = now;
                const regionName = this.parentElement.id || 'Wilayah Sulawesi Selatan';
                showKabupatenName(regionName, e);
            });
        });
        
        // Add hover and click event listeners to groups
        mapGroups.forEach(group => {
            // Hover events
            group.addEventListener('mouseenter', function(e) {
                const regionName = this.id || 'Wilayah Sulawesi Selatan';
                if (regionName !== currentHoverRegion) {
                    clearTimeout(hoverTimeout);
                    hoverTimeout = setTimeout(() => {
                        showHoverTooltip(regionName, e);
                    }, 300); // 300ms delay before showing tooltip
                }
            });
            
            group.addEventListener('mousemove', function(e) {
                if (currentHoverRegion) {
                    const regionName = this.id || 'Wilayah Sulawesi Selatan';
                    if (regionName === currentHoverRegion) {
                        const tooltip = document.querySelector('.hover-tooltip');
                        if (tooltip) {
                            const mapWrapper = document.querySelector('.map-wrapper');
                            const wrapperRect = mapWrapper.getBoundingClientRect();
                            let x = e.clientX - wrapperRect.left + 10;
                            let y = e.clientY - wrapperRect.top - 40;
                            
                            // Ensure tooltip stays within bounds
                            const tooltipRect = tooltip.getBoundingClientRect();
                            if (x + tooltipRect.width > wrapperRect.width) {
                                x = e.clientX - wrapperRect.left - tooltipRect.width - 10;
                            }
                            if (y < 0) {
                                y = e.clientY - wrapperRect.top + 20;
                            }
                            tooltip.style.left = x + 'px';
                            tooltip.style.top = y + 'px';
                        }
                    }
                }
            });
            
            group.addEventListener('mouseleave', function() {
                clearTimeout(hoverTimeout);
                hideHoverTooltip();
            });
            
            // Click events
            group.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const now = Date.now();
                if (now - lastClickTime < clickDelay) {
                    return;
                }
                lastClickTime = now;
                const regionName = this.id || 'Wilayah Sulawesi Selatan';
                showKabupatenName(regionName, e);
            });
        });

        // Function to close kabupaten alert popup
        function closeKabupatenAlert() {
            const alert = document.querySelector('.kabupaten-alert');
            if (alert) {
                alert.style.display = 'none';
            }
        }

        // Make functions globally accessible for onclick handlers
        window.closeKabupatenAlert = closeKabupatenAlert;
        window.viewRegionData = function(regionName) {
            // Redirect ke halaman data region
            window.location.href = `/region-data?region=${encodeURIComponent(regionName)}`;
        };

        // Prevent event bubbling from other elements
        document.addEventListener('click', function(e) {
            const mapWrapper = document.querySelector('.map-wrapper');
            if (!mapWrapper.contains(e.target)) {
                // Click outside map area - do nothing
                return;
            }
        });

        // Clean up tooltip when mouse leaves map area
        const mapWrapper = document.querySelector('.map-wrapper');
        if (mapWrapper) {
            mapWrapper.addEventListener('mouseleave', function() {
                clearTimeout(hoverTimeout);
                hideHoverTooltip();
            });
        }

        // Background image cycling functionality
        function initBackgroundCycling() {
            const backgrounds = document.querySelectorAll('.map-background');
            const mapSection = document.querySelector('.map-section');
            let currentIndex = 0;
            const cycleInterval = 5000; // 5 seconds per image
            let isInitialized = false;

            // Add loading state
            if (mapSection) {
                mapSection.classList.add('loading');
            }

            // Preload all background images
            function preloadImages() {
                const imagePromises = Array.from(backgrounds).map((bg, index) => {
                    return new Promise((resolve) => {
                        const img = new Image();
                        img.onload = () => {
                            bg.classList.add('loaded');
                            if (index === 0) {
                                // Show first image immediately after it loads
                                bg.classList.add('active');
                                isInitialized = true;
                            }
                            resolve();
                        };
                        img.onerror = () => {
                            // If image fails to load, still mark as loaded to avoid blocking
                            bg.classList.add('loaded');
                            bg.style.backgroundImage = 'none'; // Remove failed image
                            if (index === 0) {
                                bg.classList.add('active');
                                isInitialized = true;
                            }
                            resolve();
                        };
                        img.src = bg.style.backgroundImage.replace(/url\(['"]?(.*?)['"]?\)/i, '$1');
                    });
                });

                return Promise.all(imagePromises);
            }

            function cycleBackground() {
                if (!isInitialized) return;

                // Remove active class from current background
                backgrounds[currentIndex].classList.remove('active');
                backgrounds[currentIndex].classList.add('fade-out');

                // Move to next background
                currentIndex = (currentIndex + 1) % backgrounds.length;

                // Add active class to new background
                backgrounds[currentIndex].classList.remove('fade-out');
                backgrounds[currentIndex].classList.add('active');

                // Schedule next cycle
                setTimeout(cycleBackground, cycleInterval);
            }

            // Preload images first, then start cycling
            preloadImages().then(() => {
                // Remove loading state
                if (mapSection) {
                    mapSection.classList.remove('loading');
                }
                // Start cycling after all images are loaded
                setTimeout(cycleBackground, cycleInterval);
            });
        }

        // Initialize background cycling when page loads
        initBackgroundCycling();

    });
</script>
@endsection