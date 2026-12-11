@extends('admin.layout')
@section('title', $editing ? 'Ubah Profil Perusahaan' : 'Tambah Profil Perusahaan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">{{ $editing ? 'Ubah Profil Perusahaan' : 'Tambah Profil Perusahaan' }}</h1>
        <p class="text-secondary mb-0">Lengkapi informasi yang akan tampil di website.</p>
    </div>
    <a class="btn btn-outline-secondary" href="{{ route('admin.profil.index') }}">Kembali</a>
</div>

<form class="card admin-card" method="POST" enctype="multipart/form-data" action="{{ $editing ? route('admin.profil.update', $profile) : route('admin.profil.store') }}">
    <div class="card-body p-4">
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="nama_perusahaan">Nama perusahaan *</label><input class="form-control" id="nama_perusahaan" name="nama_perusahaan" value="{{ old('nama_perusahaan', $profile->nama_perusahaan) }}" maxlength="255" required></div>
            <div class="col-md-6"><label class="form-label" for="tagline">Tagline *</label><input class="form-control" id="tagline" name="tagline" value="{{ old('tagline', $profile->tagline) }}" maxlength="255" required></div>
            <div class="col-md-6"><label class="form-label" for="telepon">Telepon / WhatsApp *</label><input class="form-control" id="telepon" name="telepon" value="{{ old('telepon', $profile->telepon) }}" maxlength="40" required></div>
            <div class="col-md-6"><label class="form-label" for="email">Email</label><input class="form-control" id="email" type="email" name="email" value="{{ old('email', $profile->email) }}" maxlength="255"></div>
            <div class="col-12"><label class="form-label" for="alamat">Alamat *</label><textarea class="form-control" id="alamat" name="alamat" rows="2" maxlength="1000" required>{{ old('alamat', $profile->alamat) }}</textarea></div>
            <div class="col-12"><label class="form-label" for="tentang">Tentang perusahaan *</label><textarea class="form-control" id="tentang" name="tentang" rows="6" maxlength="10000" required>{{ old('tentang', $profile->tentang) }}</textarea></div>
            <div class="col-12"><label class="form-label" for="foto">Logo / foto profil (maks. 2 MB)</label><input class="form-control" id="foto" type="file" name="foto" accept="image/jpeg,image/png,image/webp">@if($profile->logo)<img class="admin-thumb mt-2" src="{{ asset($profile->logo) }}" alt="Logo saat ini">@endif</div>
        </div>
    </div>
    <div class="card-footer bg-white p-4"><button class="btn btn-danger">{{ $editing ? 'Simpan Perubahan' : 'Tambah Profil' }}</button></div>
</form>
@endsection
