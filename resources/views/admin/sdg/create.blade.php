@extends('admin.layouts.app')

@section('title', 'Create SDG - Admin')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Tambah SDG Baru</h4>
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
                    <form action="{{ route('admin.sdg.store') }}" method="POST" enctype="multipart/form-data" id="createForm">
                        @csrf
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul') }}" required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_sdg" class="form-label">Nama SDG</label>
                            <input type="text" class="form-control @error('nama_sdg') is-invalid @enderror" id="nama_sdg" name="nama_sdg" value="{{ old('nama_sdg') }}" placeholder="Jika kosong, akan menggunakan judul">
                            @error('nama_sdg')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3" required>{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="isi" class="form-label">Isi <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('isi') is-invalid @enderror" id="isi" name="isi" required>{{ old('isi') }}</textarea>
                            @error('isi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="komunitas_asal" class="form-label">Komunitas Asal</label>
                            <input type="text" class="form-control @error('komunitas_asal') is-invalid @enderror" id="komunitas_asal" name="komunitas_asal" value="{{ old('komunitas_asal') }}" placeholder="Jika kosong, akan menggunakan '-'">
                            @error('komunitas_asal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="daerah_asal" class="form-label">Daerah Asal</label>
                            <select class="form-control @error('daerah_asal') is-invalid @enderror" id="daerah_asal" name="daerah_asal">
                                <option value="">Pilih Kabupaten/Kota</option>
                                <option value="Bantaeng" {{ old('daerah_asal') == 'Bantaeng' ? 'selected' : '' }}>Bantaeng</option>
                                <option value="Barru" {{ old('daerah_asal') == 'Barru' ? 'selected' : '' }}>Barru</option>
                                <option value="Bone" {{ old('daerah_asal') == 'Bone' ? 'selected' : '' }}>Bone</option>
                                <option value="Bulukumba" {{ old('daerah_asal') == 'Bulukumba' ? 'selected' : '' }}>Bulukumba</option>
                                <option value="Enrekang" {{ old('daerah_asal') == 'Enrekang' ? 'selected' : '' }}>Enrekang</option>
                                <option value="Gowa" {{ old('daerah_asal') == 'Gowa' ? 'selected' : '' }}>Gowa</option>
                                <option value="Jeneponto" {{ old('daerah_asal') == 'Jeneponto' ? 'selected' : '' }}>Jeneponto</option>
                                <option value="Luwu" {{ old('daerah_asal') == 'Luwu' ? 'selected' : '' }}>Luwu</option>
                                <option value="Luwu Timur" {{ old('daerah_asal') == 'Luwu Timur' ? 'selected' : '' }}>Luwu Timur</option>
                                <option value="Luwu Utara" {{ old('daerah_asal') == 'Luwu Utara' ? 'selected' : '' }}>Luwu Utara</option>
                                <option value="Makassar" {{ old('daerah_asal') == 'Makassar' ? 'selected' : '' }}>Makassar</option>
                                <option value="Maros" {{ old('daerah_asal') == 'Maros' ? 'selected' : '' }}>Maros</option>
                                <option value="Palopo" {{ old('daerah_asal') == 'Palopo' ? 'selected' : '' }}>Palopo</option>
                                <option value="Pangkep" {{ old('daerah_asal') == 'Pangkep' ? 'selected' : '' }}>Pangkep</option>
                                <option value="Parepare" {{ old('daerah_asal') == 'Parepare' ? 'selected' : '' }}>Parepare</option>
                                <option value="Pinrang" {{ old('daerah_asal') == 'Pinrang' ? 'selected' : '' }}>Pinrang</option>
                                <option value="Selayar" {{ old('daerah_asal') == 'Selayar' ? 'selected' : '' }}>Selayar</option>
                                <option value="Sidenreng Rappang" {{ old('daerah_asal') == 'Sidenreng Rappang' ? 'selected' : '' }}>Sidenreng Rappang</option>
                                <option value="Sinjai" {{ old('daerah_asal') == 'Sinjai' ? 'selected' : '' }}>Sinjai</option>
                                <option value="Soppeng" {{ old('daerah_asal') == 'Soppeng' ? 'selected' : '' }}>Soppeng</option>
                                <option value="Takalar" {{ old('daerah_asal') == 'Takalar' ? 'selected' : '' }}>Takalar</option>
                                <option value="Tana Toraja" {{ old('daerah_asal') == 'Tana Toraja' ? 'selected' : '' }}>Tana Toraja</option>
                                <option value="Toraja Utara" {{ old('daerah_asal') == 'Toraja Utara' ? 'selected' : '' }}>Toraja Utara</option>
                                <option value="Wajo" {{ old('daerah_asal') == 'Wajo' ? 'selected' : '' }}>Wajo</option>
                            </select>
                            @error('daerah_asal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="">Pilih Status</option>
                                @foreach($statusOptions as $value => $label)
                                    <option value="{{ $value }}" {{ old('status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar <span class="text-danger">*</span></label>
                            <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar" accept="image/*" required>
                            <small class="form-text text-muted">Format yang diperbolehkan: JPG, JPEG, PNG. Maksimal ukuran: 2MB</small>
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="media" class="form-label">Media Tambahan (Gambar/Video)</label>
                            <input type="file" class="form-control @error('media') is-invalid @enderror" id="media" name="media[]" accept="image/*,video/*" multiple>
                            <small class="form-text text-muted">Bisa upload lebih dari satu file. Format: JPG, JPEG, PNG, GIF, MP4, WEBM, OGG. Maksimal 10MB per file.</small>
                            @error('media')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="link_resource" class="form-label">Link Resource</label>
                            <textarea class="form-control @error('link_resource') is-invalid @enderror" id="link_resource" name="link_resource" rows="2" placeholder="https://contoh.com/link1\nhttps://contoh.com/link2">{{ old('link_resource') }}</textarea>
                            <small class="form-text text-muted">Bisa input lebih dari satu link, pisahkan dengan baris baru.</small>
                            @error('link_resource')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.sdg.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary" onclick="submitForm()">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/35.0.1/classic/ckeditor.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script>
    let editor;
    ClassicEditor
        .create(document.querySelector('#isi'))
        .then(newEditor => {
            editor = newEditor;
        })
        .catch(error => {
            console.error(error);
        });

    function submitForm() {
        const form = document.getElementById('createForm');
        const isiContent = editor.getData();
        let hiddenIsi = document.getElementById('hidden_isi');
        if (!hiddenIsi) {
            hiddenIsi = document.createElement('input');
            hiddenIsi.type = 'hidden';
            hiddenIsi.name = 'isi';
            hiddenIsi.id = 'hidden_isi';
            form.appendChild(hiddenIsi);
        }
        hiddenIsi.value = isiContent;
        form.submit();
    }

    // Inisialisasi Select2 untuk pencarian kabupaten
    $(document).ready(function() {
        $('#daerah_asal').select2({
            placeholder: 'Pilih Kabupaten/Kota',
            allowClear: true,
            width: '100%'
        });
    });
</script>
@endsection 