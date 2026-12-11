@extends('admin.layout')
@section('title', 'Profil Perusahaan')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Profil Perusahaan</h1>
        <p class="text-secondary mb-0">Kelola informasi perusahaan yang tampil di website.</p>
    </div>
    <a class="btn btn-danger" href="{{ route('admin.profil.create') }}">+ Tambah Profil</a>
</div>

<div class="card admin-card">
    <div class="table-responsive">
        <table class="table admin-table align-middle mb-0">
            <thead><tr><th class="ps-4">Logo</th><th>Nama Perusahaan</th><th>Telepon</th><th>Email</th><th class="text-end pe-4">Aksi</th></tr></thead>
            <tbody>
                @forelse($profiles as $profile)
                    <tr>
                        <td class="ps-4">@if($profile->logo)<img src="{{ asset($profile->logo) }}" alt="Logo {{ $profile->nama_perusahaan }}">@else<span class="text-secondary">-</span>@endif</td>
                        <td><strong>{{ $profile->nama_perusahaan }}</strong><div class="small text-secondary">{{ $profile->tagline }}</div></td>
                        <td>{{ $profile->telepon }}</td>
                        <td>{{ $profile->email ?: '-' }}</td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-2">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.profil.edit', $profile) }}">Ubah</a>
                                <form method="POST" action="{{ route('admin.profil.destroy', $profile) }}" onsubmit="return confirm('Hapus profil perusahaan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-5">Belum ada profil perusahaan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($profiles->hasPages())<div class="card-footer bg-white">{{ $profiles->links() }}</div>@endif
</div>
@endsection
