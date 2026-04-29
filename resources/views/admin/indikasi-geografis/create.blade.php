@extends('admin.layouts.app')

@section('title', 'Tambah Indikasi Geografis - Admin')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Tambah Indikasi Geografis Baru</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('admin.indikasi-geografis.store') }}" method="POST" enctype="multipart/form-data" id="createForm">
                        @csrf
                        <div class="mb-3">
                            <label for="no_indikasi_geografis" class="form-label">No. Indikasi Geografis <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('no_indikasi_geografis') is-invalid @enderror" id="no_indikasi_geografis" name="no_indikasi_geografis" value="{{ old('no_indikasi_geografis') }}" required>
                            @error('no_indikasi_geografis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul') }}" required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_pemilik" class="form-label">Nama Pemilik <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_pemilik') is-invalid @enderror" id="nama_pemilik" name="nama_pemilik" value="{{ old('nama_pemilik') }}" required>
                            @error('nama_pemilik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="tgl_pemberian" class="form-label">Tanggal Pemberian <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tgl_pemberian') is-invalid @enderror" id="tgl_pemberian" name="tgl_pemberian" value="{{ old('tgl_pemberian') }}" required>
                            @error('tgl_pemberian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="karakteristik" class="form-label">Karakteristik <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('karakteristik') is-invalid @enderror" id="karakteristik" name="karakteristik" rows="3" required>{{ old('karakteristik') }}</textarea>
                            @error('karakteristik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="lingkungan" class="form-label">Lingkungan <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('lingkungan') is-invalid @enderror" id="lingkungan" name="lingkungan" rows="3" required>{{ old('lingkungan') }}</textarea>
                            @error('lingkungan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="batas_wilayah" class="form-label">Batas Wilayah <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('batas_wilayah') is-invalid @enderror" id="batas_wilayah" name="batas_wilayah" rows="3" required>{{ old('batas_wilayah') }}</textarea>
                            @error('batas_wilayah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="daerah_asal" class="form-label">Daerah Asal <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('daerah_asal') is-invalid @enderror" id="daerah_asal" name="daerah_asal" value="{{ old('daerah_asal', 'Sulawesi Selatan') }}" required>
                            @error('daerah_asal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="didaftar" {{ old('status') == 'didaftar' ? 'selected' : '' }}>Didaftar</option>
                                <option value="dalam proses" {{ old('status') == 'dalam proses' ? 'selected' : '' }}>Dalam Proses</option>
                                <option value="ditolak" {{ old('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                <option value="ditarik kembali" {{ old('status') == 'ditarik kembali' ? 'selected' : '' }}>Ditarik Kembali</option>
                                <option value="dibatalkan" {{ old('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="logo" class="form-label">Logo (Opsional)</label>
                            <input type="file" class="form-control @error('logo') is-invalid @enderror" id="logo" name="logo" accept="image/*">
                            <small class="form-text text-muted">Format yang diperbolehkan: JPG, JPEG, PNG. Maksimal ukuran: 2MB</small>
                            @error('logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.indikasi-geografis.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection 