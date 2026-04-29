@extends('admin.layouts.app')

@section('title', 'Edit PT - Admin')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit PT</h1>
        <a href="{{ route('admin.pt.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.pt.update', $pt->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul', $pt->judul) }}" required>
                    @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="nama_pt" class="form-label">Nama PT <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pt" id="nama_pt" class="form-control @error('nama_pt') is-invalid @enderror" value="{{ old('nama_pt', $pt->nama_pt) }}" required>
                    @error('nama_pt')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3" required>{{ old('deskripsi', $pt->deskripsi) }}</textarea>
                    @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="isi" class="form-label">Isi <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('isi') is-invalid @enderror" id="isi" name="isi" required>{{ old('isi', $pt->isi) }}</textarea>
                    @error('isi')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="komunitas_asal" class="form-label">Komunitas Asal <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('komunitas_asal') is-invalid @enderror" id="komunitas_asal" name="komunitas_asal" value="{{ old('komunitas_asal', $pt->komunitas_asal) }}" required>
                    @error('komunitas_asal')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="daerah_asal" class="form-label">Daerah Asal</label>
                    <select class="form-control @error('daerah_asal') is-invalid @enderror" id="daerah_asal" name="daerah_asal">
                        <option value="">Pilih Kabupaten/Kota</option>
                        <option value="Bantaeng" {{ old('daerah_asal', $pt->daerah_asal) == 'Bantaeng' ? 'selected' : '' }}>Bantaeng</option>
                        <option value="Barru" {{ old('daerah_asal', $pt->daerah_asal) == 'Barru' ? 'selected' : '' }}>Barru</option>
                        <option value="Bone" {{ old('daerah_asal', $pt->daerah_asal) == 'Bone' ? 'selected' : '' }}>Bone</option>
                        <option value="Bulukumba" {{ old('daerah_asal', $pt->daerah_asal) == 'Bulukumba' ? 'selected' : '' }}>Bulukumba</option>
                        <option value="Enrekang" {{ old('daerah_asal', $pt->daerah_asal) == 'Enrekang' ? 'selected' : '' }}>Enrekang</option>
                        <option value="Gowa" {{ old('daerah_asal', $pt->daerah_asal) == 'Gowa' ? 'selected' : '' }}>Gowa</option>
                        <option value="Jeneponto" {{ old('daerah_asal', $pt->daerah_asal) == 'Jeneponto' ? 'selected' : '' }}>Jeneponto</option>
                        <option value="Luwu" {{ old('daerah_asal', $pt->daerah_asal) == 'Luwu' ? 'selected' : '' }}>Luwu</option>
                        <option value="Luwu Timur" {{ old('daerah_asal', $pt->daerah_asal) == 'Luwu Timur' ? 'selected' : '' }}>Luwu Timur</option>
                        <option value="Luwu Utara" {{ old('daerah_asal', $pt->daerah_asal) == 'Luwu Utara' ? 'selected' : '' }}>Luwu Utara</option>
                        <option value="Makassar" {{ old('daerah_asal', $pt->daerah_asal) == 'Makassar' ? 'selected' : '' }}>Makassar</option>
                        <option value="Maros" {{ old('daerah_asal', $pt->daerah_asal) == 'Maros' ? 'selected' : '' }}>Maros</option>
                        <option value="Palopo" {{ old('daerah_asal', $pt->daerah_asal) == 'Palopo' ? 'selected' : '' }}>Palopo</option>
                        <option value="Pangkep" {{ old('daerah_asal', $pt->daerah_asal) == 'Pangkep' ? 'selected' : '' }}>Pangkep</option>
                        <option value="Parepare" {{ old('daerah_asal', $pt->daerah_asal) == 'Parepare' ? 'selected' : '' }}>Parepare</option>
                        <option value="Pinrang" {{ old('daerah_asal', $pt->daerah_asal) == 'Pinrang' ? 'selected' : '' }}>Pinrang</option>
                        <option value="Selayar" {{ old('daerah_asal', $pt->daerah_asal) == 'Selayar' ? 'selected' : '' }}>Selayar</option>
                        <option value="Sidenreng Rappang" {{ old('daerah_asal', $pt->daerah_asal) == 'Sidenreng Rappang' ? 'selected' : '' }}>Sidenreng Rappang</option>
                        <option value="Sinjai" {{ old('daerah_asal', $pt->daerah_asal) == 'Sinjai' ? 'selected' : '' }}>Sinjai</option>
                        <option value="Soppeng" {{ old('daerah_asal', $pt->daerah_asal) == 'Soppeng' ? 'selected' : '' }}>Soppeng</option>
                        <option value="Takalar" {{ old('daerah_asal', $pt->daerah_asal) == 'Takalar' ? 'selected' : '' }}>Takalar</option>
                        <option value="Tana Toraja" {{ old('daerah_asal', $pt->daerah_asal) == 'Tana Toraja' ? 'selected' : '' }}>Tana Toraja</option>
                        <option value="Toraja Utara" {{ old('daerah_asal', $pt->daerah_asal) == 'Toraja Utara' ? 'selected' : '' }}>Toraja Utara</option>
                        <option value="Wajo" {{ old('daerah_asal', $pt->daerah_asal) == 'Wajo' ? 'selected' : '' }}>Wajo</option>
                    </select>
                    @error('daerah_asal')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Telah Divalidasi" {{ old('status') == 'Telah Divalidasi' ? 'selected' : '' }}>Telah Divalidasi</option>
                        <option value="Telah Diperbaiki" {{ old('status') == 'Telah Diperbaiki' ? 'selected' : '' }}>Telah Diperbaiki</option>
                        <option value="Proses Perbaikan" {{ old('status') == 'Proses Perbaikan' ? 'selected' : '' }}>Proses Perbaikan</option>
                        <option value="Permohonan Baru" {{ old('status') == 'Permohonan Baru' ? 'selected' : '' }}>Permohonan Baru</option>
                        <option value="Perbaikan Ulang" {{ old('status') == 'Perbaikan Ulang' ? 'selected' : '' }}>Perbaikan Ulang</option>
                        <option value="Ditolak" {{ old('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                        <option value="Belum Divalidasi" {{ old('status') == 'Belum Divalidasi' ? 'selected' : '' }}>Belum Divalidasi</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="gambar" class="form-label">Gambar</label>
                    <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar" accept="image/*">
                    <small class="form-text text-muted">Format yang diperbolehkan: JPG, JPEG, PNG. Maksimal ukuran: 2MB.<br>Biarkan kosong jika tidak ingin mengubah gambar.</small>
                    @if($pt->gambar)
                    <div class="mt-2">
                        <label>Current Image:</label><br>
                        <img src="{{ asset('storage/gambar/' . $pt->gambar) }}" alt="Current Image" style="max-width: 200px;">
                    </div>
                    @endif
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
                    @if(isset($pt->media) && is_array($pt->media) && count($pt->media) > 0)
                    <div class="mt-2">
                        <label>Media Saat Ini:</label><br>
                        @foreach($pt->media as $media)
                            @if(Str::endsWith(strtolower($media), ['.jpg','.jpeg','.png','.gif']))
                                <img src="{{ asset('media/' . $media) }}" alt="media" style="max-width: 60px; max-height: 60px; margin:2px;">
                            @elseif(Str::endsWith(strtolower($media), ['.mp4','.webm','.ogg','.mov']))
                                <video src="{{ asset('media/' . $media) }}" controls style="max-width: 90px; max-height: 60px; margin:2px;"></video>
                            @endif
                        @endforeach
                    </div>
                    @endif
                </div>
                <div class="mb-3">
                    <label for="link_resource" class="form-label">Link Resource</label>
                    <textarea class="form-control @error('link_resource') is-invalid @enderror" id="link_resource" name="link_resource" rows="2" placeholder="https://contoh.com/link1\nhttps://contoh.com/link2">{{ old('link_resource', is_array($pt->link_resource) ? implode("\n", $pt->link_resource) : $pt->link_resource) }}</textarea>
                    <small class="form-text text-muted">Bisa input lebih dari satu link, pisahkan dengan baris baru.</small>
                    @error('link_resource')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('admin.pt.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/35.0.1/classic/ckeditor.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script>
    // Initialize CKEditor for rich text editing
    ClassicEditor
        .create(document.querySelector('#isi'))
        .catch(error => {
            console.error(error);
        });

    // Preview image before upload
    document.getElementById('gambar').addEventListener('change', function(e) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.createElement('img');
            preview.src = e.target.result;
            preview.style.maxWidth = '200px';
            preview.style.marginTop = '10px';
            
            const previewContainer = document.getElementById('gambar').parentElement;
            const oldPreview = previewContainer.querySelector('img[alt="Preview"]');
            if (oldPreview) {
                oldPreview.remove();
            }
            preview.alt = 'Preview';
            previewContainer.insertBefore(preview, previewContainer.querySelector('small'));
        }
        reader.readAsDataURL(e.target.files[0]);
    });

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
        $('form').on('submit', function(e) {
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