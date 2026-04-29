@extends('admin.layouts.app')

@section('title', 'Edit Indikasi Geografis - Admin')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Indikasi Geografis</h1>
        <a href="{{ route('admin.indikasi-geografis.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.indikasi-geografis.update', $indikasi_geografi) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="no_indikasi_geografis" class="form-label">No. Indikasi Geografis <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('no_indikasi_geografis') is-invalid @enderror" id="no_indikasi_geografis" name="no_indikasi_geografis" value="{{ old('no_indikasi_geografis', $indikasi_geografi->no_indikasi_geografis) }}" required>
                    @error('no_indikasi_geografis')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul', $indikasi_geografi->judul) }}" required>
                    @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="nama_pemilik" class="form-label">Nama Pemilik <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_pemilik') is-invalid @enderror" id="nama_pemilik" name="nama_pemilik" value="{{ old('nama_pemilik', $indikasi_geografi->nama_pemilik) }}" required>
                    @error('nama_pemilik')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="tgl_pemberian" class="form-label">Tanggal Pemberian <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tgl_pemberian') is-invalid @enderror" id="tgl_pemberian" name="tgl_pemberian" value="{{ old('tgl_pemberian', $indikasi_geografi->tgl_pemberian ? $indikasi_geografi->tgl_pemberian->format('Y-m-d') : '') }}" required>
                    @error('tgl_pemberian')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="karakteristik" class="form-label">Karakteristik <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('karakteristik') is-invalid @enderror" id="karakteristik" name="karakteristik" rows="3" required>{{ old('karakteristik', $indikasi_geografi->karakteristik) }}</textarea>
                    @error('karakteristik')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="lingkungan" class="form-label">Lingkungan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('lingkungan') is-invalid @enderror" id="lingkungan" name="lingkungan" rows="3" required>{{ old('lingkungan', $indikasi_geografi->lingkungan) }}</textarea>
                    @error('lingkungan')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="batas_wilayah" class="form-label">Batas Wilayah <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('batas_wilayah') is-invalid @enderror" id="batas_wilayah" name="batas_wilayah" rows="3" required>{{ old('batas_wilayah', $indikasi_geografi->batas_wilayah) }}</textarea>
                    @error('batas_wilayah')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="daerah_asal" class="form-label">Daerah Asal</label>
                    <select class="form-control @error('daerah_asal') is-invalid @enderror" id="daerah_asal" name="daerah_asal">
                        <option value="">Pilih Kabupaten/Kota</option>
                        <option value="Bantaeng" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Bantaeng' ? 'selected' : '' }}>Bantaeng</option>
                        <option value="Barru" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Barru' ? 'selected' : '' }}>Barru</option>
                        <option value="Bone" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Bone' ? 'selected' : '' }}>Bone</option>
                        <option value="Bulukumba" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Bulukumba' ? 'selected' : '' }}>Bulukumba</option>
                        <option value="Enrekang" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Enrekang' ? 'selected' : '' }}>Enrekang</option>
                        <option value="Gowa" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Gowa' ? 'selected' : '' }}>Gowa</option>
                        <option value="Jeneponto" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Jeneponto' ? 'selected' : '' }}>Jeneponto</option>
                        <option value="Luwu" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Luwu' ? 'selected' : '' }}>Luwu</option>
                        <option value="Luwu Timur" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Luwu Timur' ? 'selected' : '' }}>Luwu Timur</option>
                        <option value="Luwu Utara" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Luwu Utara' ? 'selected' : '' }}>Luwu Utara</option>
                        <option value="Makassar" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Makassar' ? 'selected' : '' }}>Makassar</option>
                        <option value="Maros" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Maros' ? 'selected' : '' }}>Maros</option>
                        <option value="Palopo" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Palopo' ? 'selected' : '' }}>Palopo</option>
                        <option value="Pangkep" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Pangkep' ? 'selected' : '' }}>Pangkep</option>
                        <option value="Parepare" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Parepare' ? 'selected' : '' }}>Parepare</option>
                        <option value="Pinrang" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Pinrang' ? 'selected' : '' }}>Pinrang</option>
                        <option value="Selayar" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Selayar' ? 'selected' : '' }}>Selayar</option>
                        <option value="Sidenreng Rappang" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Sidenreng Rappang' ? 'selected' : '' }}>Sidenreng Rappang</option>
                        <option value="Sinjai" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Sinjai' ? 'selected' : '' }}>Sinjai</option>
                        <option value="Soppeng" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Soppeng' ? 'selected' : '' }}>Soppeng</option>
                        <option value="Takalar" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Takalar' ? 'selected' : '' }}>Takalar</option>
                        <option value="Tana Toraja" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Tana Toraja' ? 'selected' : '' }}>Tana Toraja</option>
                        <option value="Toraja Utara" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Toraja Utara' ? 'selected' : '' }}>Toraja Utara</option>
                        <option value="Wajo" {{ old('daerah_asal', $indikasi_geografi->daerah_asal) == 'Wajo' ? 'selected' : '' }}>Wajo</option>
                    </select>
                    @error('daerah_asal')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="didaftar" {{ old('status', $indikasi_geografi->status) == 'didaftar' ? 'selected' : '' }}>Didaftar</option>
                        <option value="dalam proses" {{ old('status', $indikasi_geografi->status) == 'dalam proses' ? 'selected' : '' }}>Dalam Proses</option>
                        <option value="ditolak" {{ old('status', $indikasi_geografi->status) == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        <option value="ditarik kembali" {{ old('status', $indikasi_geografi->status) == 'ditarik kembali' ? 'selected' : '' }}>Ditarik Kembali</option>
                        <option value="dibatalkan" {{ old('status', $indikasi_geografi->status) == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="logo" class="form-label">Logo (Opsional)</label>
                    <input type="file" class="form-control @error('logo') is-invalid @enderror" id="logo" name="logo" accept="image/*">
                    <small class="form-text text-muted">Format yang diperbolehkan: JPG, JPEG, PNG. Maksimal ukuran: 2MB.<br>Biarkan kosong jika tidak ingin mengubah logo.</small>
                    @if($indikasi_geografi->logo)
                    <div class="mt-2">
                        <label>Logo Saat Ini:</label><br>
                        <img src="{{ asset('storage/' . $indikasi_geografi->logo) }}" alt="Current Logo" style="max-width: 200px;">
                    </div>
                    @endif
                    @error('logo')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('admin.indikasi-geografis.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection