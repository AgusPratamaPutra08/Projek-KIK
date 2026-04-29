@extends('admin.layouts.app')

@section('title', 'Edit EBT - Admin')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit EBT</h1>
        <a href="{{ route('admin.ebt.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.ebt.update', $ebt->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul', $ebt->judul) }}" required>
                    @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="nama_ki_komunal" class="form-label">Nama KI Komunal</label>
                    <input type="text" class="form-control @error('nama_ki_komunal') is-invalid @enderror" id="nama_ki_komunal" name="nama_ki_komunal" value="{{ old('nama_ki_komunal', $ebt->nama_ki_komunal) }}" placeholder="Jika kosong, akan menggunakan judul">
                    @error('nama_ki_komunal')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3" required>{{ old('deskripsi', $ebt->deskripsi) }}</textarea>
                    @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="isi" class="form-label">Isi <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('isi') is-invalid @enderror" id="isi" name="isi" required>{{ old('isi', $ebt->isi) }}</textarea>
                    @error('isi')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="komunitas_asal" class="form-label">Komunitas Asal</label>
                    <input type="text" class="form-control @error('komunitas_asal') is-invalid @enderror" id="komunitas_asal" name="komunitas_asal" value="{{ old('komunitas_asal', $ebt->komunitas_asal) }}" placeholder="Jika kosong, akan menggunakan '-'">
                    @error('komunitas_asal')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="daerah_asal" class="form-label">Daerah Asal</label>
                    <select class="form-control @error('daerah_asal') is-invalid @enderror" id="daerah_asal" name="daerah_asal">
                        <option value="">Pilih Kabupaten/Kota</option>
                        <option value="Bantaeng" {{ old('daerah_asal', $ebt->daerah_asal) == 'Bantaeng' ? 'selected' : '' }}>Bantaeng</option>
                        <option value="Barru" {{ old('daerah_asal', $ebt->daerah_asal) == 'Barru' ? 'selected' : '' }}>Barru</option>
                        <option value="Bone" {{ old('daerah_asal', $ebt->daerah_asal) == 'Bone' ? 'selected' : '' }}>Bone</option>
                        <option value="Bulukumba" {{ old('daerah_asal', $ebt->daerah_asal) == 'Bulukumba' ? 'selected' : '' }}>Bulukumba</option>
                        <option value="Enrekang" {{ old('daerah_asal', $ebt->daerah_asal) == 'Enrekang' ? 'selected' : '' }}>Enrekang</option>
                        <option value="Gowa" {{ old('daerah_asal', $ebt->daerah_asal) == 'Gowa' ? 'selected' : '' }}>Gowa</option>
                        <option value="Jeneponto" {{ old('daerah_asal', $ebt->daerah_asal) == 'Jeneponto' ? 'selected' : '' }}>Jeneponto</option>
                        <option value="Luwu" {{ old('daerah_asal', $ebt->daerah_asal) == 'Luwu' ? 'selected' : '' }}>Luwu</option>
                        <option value="Luwu Timur" {{ old('daerah_asal', $ebt->daerah_asal) == 'Luwu Timur' ? 'selected' : '' }}>Luwu Timur</option>
                        <option value="Luwu Utara" {{ old('daerah_asal', $ebt->daerah_asal) == 'Luwu Utara' ? 'selected' : '' }}>Luwu Utara</option>
                        <option value="Makassar" {{ old('daerah_asal', $ebt->daerah_asal) == 'Makassar' ? 'selected' : '' }}>Makassar</option>
                        <option value="Maros" {{ old('daerah_asal', $ebt->daerah_asal) == 'Maros' ? 'selected' : '' }}>Maros</option>
                        <option value="Palopo" {{ old('daerah_asal', $ebt->daerah_asal) == 'Palopo' ? 'selected' : '' }}>Palopo</option>
                        <option value="Pangkep" {{ old('daerah_asal', $ebt->daerah_asal) == 'Pangkep' ? 'selected' : '' }}>Pangkep</option>
                        <option value="Parepare" {{ old('daerah_asal', $ebt->daerah_asal) == 'Parepare' ? 'selected' : '' }}>Parepare</option>
                        <option value="Pinrang" {{ old('daerah_asal', $ebt->daerah_asal) == 'Pinrang' ? 'selected' : '' }}>Pinrang</option>
                        <option value="Selayar" {{ old('daerah_asal', $ebt->daerah_asal) == 'Selayar' ? 'selected' : '' }}>Selayar</option>
                        <option value="Sidenreng Rappang" {{ old('daerah_asal', $ebt->daerah_asal) == 'Sidenreng Rappang' ? 'selected' : '' }}>Sidenreng Rappang</option>
                        <option value="Sinjai" {{ old('daerah_asal', $ebt->daerah_asal) == 'Sinjai' ? 'selected' : '' }}>Sinjai</option>
                        <option value="Soppeng" {{ old('daerah_asal', $ebt->daerah_asal) == 'Soppeng' ? 'selected' : '' }}>Soppeng</option>
                        <option value="Takalar" {{ old('daerah_asal', $ebt->daerah_asal) == 'Takalar' ? 'selected' : '' }}>Takalar</option>
                        <option value="Tana Toraja" {{ old('daerah_asal', $ebt->daerah_asal) == 'Tana Toraja' ? 'selected' : '' }}>Tana Toraja</option>
                        <option value="Toraja Utara" {{ old('daerah_asal', $ebt->daerah_asal) == 'Toraja Utara' ? 'selected' : '' }}>Toraja Utara</option>
                        <option value="Wajo" {{ old('daerah_asal', $ebt->daerah_asal) == 'Wajo' ? 'selected' : '' }}>Wajo</option>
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
                            <option value="{{ $value }}" {{ old('status', $ebt->status) == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="gambar" class="form-label">Gambar</label>
                    <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar" accept="image/*">
                    <small class="form-text text-muted">Format yang diperbolehkan: JPG, JPEG, PNG. Maksimal ukuran: 2MB.<br>Biarkan kosong jika tidak ingin mengubah gambar.</small>
                    @if($ebt->gambar)
                    <div class="mt-2">
                        <label>Current Image:</label><br>
                        <img src="{{ asset('storage/gambar/' . $ebt->gambar) }}" alt="Current Image" style="max-width: 200px;">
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
                    @error('media')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if(isset($ebt->media) && is_array($ebt->media) && count($ebt->media) > 0)
                    <div class="mt-2">
                        <label>Media Saat Ini:</label><br>
                        @foreach($ebt->media as $media)
                            @if(Str::endsWith($media, ['.jpg','.jpeg','.png','.gif']))
                                <img src="{{ asset('media/' . $media) }}" alt="media" style="max-width: 60px; max-height: 60px; margin:2px;">
                            @elseif(Str::endsWith($media, ['.mp4','.webm','.ogg']))
                                <video src="{{ asset('media/' . $media) }}" controls style="max-width: 90px; max-height: 60px; margin:2px;"></video>
                            @endif
                        @endforeach
                    </div>
                    @endif
                </div>
                <div class="mb-3">
                    <label for="link_resource" class="form-label">Link Resource</label>
                    <textarea class="form-control @error('link_resource') is-invalid @enderror" id="link_resource" name="link_resource" rows="2" placeholder="https://contoh.com/link1\nhttps://contoh.com/link2">{{ old('link_resource', is_array($ebt->link_resource) ? implode("\n", $ebt->link_resource) : $ebt->link_resource) }}</textarea>
                    <small class="form-text text-muted">Bisa input lebih dari satu link, pisahkan dengan baris baru.</small>
                    @error('link_resource')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('admin.ebt.index') }}" class="btn btn-secondary">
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
    });
</script>
@endsection 