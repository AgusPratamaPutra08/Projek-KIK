@extends('admin.layouts.app')

@section('title', 'Download Template Indikasi Geografis')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-body text-center">
            <h3 class="mb-4">Download Template Excel Indikasi Geografis</h3>
            <p>Silakan klik tombol di bawah ini untuk mengunduh template Excel Indikasi Geografis terbaru.</p>
            <a href="{{ route('admin.indikasi-geografis.template.download') }}" class="btn btn-success btn-lg">
                <i class="fas fa-download"></i> Download Template Excel
            </a>
            <div class="mt-4">
                <a href="{{ route('admin.indikasi-geografis.index') }}" class="btn btn-secondary">Kembali ke Daftar Indikasi Geografis</a>
            </div>
        </div>
    </div>
</div>
@endsection 