@extends('admin.layouts.app')

@section('title', 'Create EBT - Admin')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Tambah EBT Baru</h4>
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
                    <form action="{{ route('admin.ebt.store') }}" method="POST" enctype="multipart/form-data" id="createForm">
                        @csrf
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul') }}" required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_ki_komunal" class="form-label">Nama KI Komunal</label>
                            <input type="text" class="form-control @error('nama_ki_komunal') is-invalid @enderror" id="nama_ki_komunal" name="nama_ki_komunal" value="{{ old('nama_ki_komunal') }}" placeholder="Jika kosong, akan menggunakan judul">
                            @error('nama_ki_komunal')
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
                            <small class="form-text text-muted">Bisa upload lebih dari satu file. Format: JPG, JPEG, PNG, GIF, MP4, WEBM, OGG, MOV. Maksimal 1GB per file.</small>
                            
                            <!-- Progress Bar -->
                            <div id="upload-progress" class="mt-2" style="display: none;">
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                                </div>
                                <small class="text-muted" id="upload-status">Mempersiapkan upload...</small>
                            </div>
                            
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
                            <a href="{{ route('admin.ebt.index') }}" class="btn btn-secondary">Kembali</a>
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

        // Handle file upload progress
        $('#media').on('change', function() {
            const files = this.files;
            if (files.length > 0) {
                let totalSize = 0;
                for (let i = 0; i < files.length; i++) {
                    totalSize += files[i].size;
                }
                
                // Show progress bar for files larger than 50MB
                if (totalSize > 50 * 1024 * 1024) {
                    $('#upload-progress').show();
                    $('#upload-status').text('File besar terdeteksi. Upload mungkin memakan waktu lama...');
                }
            }
        });

        // Form submission with progress
        $('#createForm').on('submit', function(e) {
            const mediaFiles = $('#media')[0].files;
            if (mediaFiles.length > 0) {
                let totalSize = 0;
                for (let i = 0; i < mediaFiles.length; i++) {
                    totalSize += mediaFiles[i].size;
                }
                
                if (totalSize > 100 * 1024 * 1024) { // 100MB
                    if (!confirm('Anda akan mengupload file yang besar (' + (totalSize / (1024 * 1024)).toFixed(1) + 'MB). Upload mungkin memakan waktu lama. Lanjutkan?')) {
                        e.preventDefault();
                        return false;
                    }
                    
                    $('#upload-progress').show();
                    $('#upload-status').text('Upload sedang berlangsung, mohon tunggu...');
                    
                    // Disable submit button
                    $('button[type="submit"]').prop('disabled', true).text('Uploading...');
                }
            }
        });
    });
</script>
@endsection 