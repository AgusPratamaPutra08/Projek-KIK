@extends('admin.layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="container mt-4" style="max-width: 500px;">
    <h2 class="mb-4">Edit Profile</h2>
    <form method="POST" action="{{ route('admin.profile.update') }}">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3 position-relative">
            <label for="current_password" class="form-label">Password Lama <span class="text-danger">*</span></label>
            <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" autocomplete="current-password" required>
            <span id="currentPasswordStatus" style="position:absolute; right:12px; top:38px; font-size:1.3em;"></span>
            @error('current_password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password Baru <span class="text-muted">(Opsional)</span></label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" autocomplete="new-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ url()->previous() }}" class="btn btn-secondary ms-2">Batal</a>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('current_password');
    const statusIcon = document.getElementById('currentPasswordStatus');
    let lastValue = '';
    let timeout = null;
    input.addEventListener('input', function() {
        const val = input.value;
        if (val.length < 3) {
            statusIcon.innerHTML = '';
            return;
        }
        if (val === lastValue) return;
        lastValue = val;
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            fetch("{{ route('admin.profile.checkPassword') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                },
                body: JSON.stringify({ password: val })
            })
            .then(res => res.json())
            .then(data => {
                if (data.valid) {
                    statusIcon.innerHTML = '<i class="fas fa-check-circle text-success"></i>';
                } else {
                    statusIcon.innerHTML = '<i class="fas fa-times-circle text-danger"></i>';
                }
            })
            .catch(() => {
                statusIcon.innerHTML = '';
            });
        }, 400);
    });
});
</script>
@endpush 