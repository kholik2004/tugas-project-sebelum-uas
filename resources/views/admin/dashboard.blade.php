@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
@php
    $stats = [
        ['label' => 'Armada', 'count' => $mobilCount, 'key' => 'armada', 'tone' => 'red', 'caption' => 'Kendaraan terdaftar'],
        ['label' => 'Artikel', 'count' => $articleCount, 'key' => 'artikel', 'tone' => 'blue', 'caption' => 'Konten berita'],
        ['label' => 'Foto Galeri', 'count' => $galleryCount, 'key' => 'galeri', 'tone' => 'amber', 'caption' => 'Dokumentasi usaha'],
        ['label' => 'Profil Perusahaan', 'count' => $profileCount, 'key' => 'profil', 'tone' => 'green', 'caption' => 'Informasi perusahaan'],
    ];
    $shortcuts = [
        ['label' => 'Tambah Armada', 'description' => 'Daftarkan kendaraan baru', 'route' => 'admin.armada.create', 'symbol' => '+'],
        ['label' => 'Tulis Artikel', 'description' => 'Buat berita atau informasi', 'route' => 'admin.artikel.create', 'symbol' => '✎'],
        ['label' => 'Tambah Foto', 'description' => 'Perbarui galeri website', 'route' => 'admin.galeri.create', 'symbol' => '▧'],
        ['label' => 'Kelola Profil', 'description' => 'Ubah identitas perusahaan', 'route' => 'admin.profil.index', 'symbol' => '↗'],
    ];
@endphp

<div class="admin-dashboard">
    <section class="dashboard-welcome mb-4">
        <div class="dashboard-welcome-copy">
            <span class="dashboard-eyebrow">PUSAT KONTROL WEBSITE</span>
            <h1>Dashboard</h1>
            <p>Selamat datang, {{ $currentAdmin->name ?? 'Admin' }}. Kelola Kholik Rent Car dari satu tempat.</p>
        </div>
        <div class="dashboard-welcome-actions">
            <span class="dashboard-date">{{ now()->format('d/m/Y') }}</span>
            <a href="{{ route('admin.laporan.armada') }}" class="btn dashboard-report-btn">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v11m0 0 4-4m-4 4-4-4M5 17v3h14v-3"/></svg>
                Unduh Laporan PDF
            </a>
        </div>
        <span class="dashboard-orbit dashboard-orbit-one" aria-hidden="true"></span>
        <span class="dashboard-orbit dashboard-orbit-two" aria-hidden="true"></span>
    </section>

    <section class="row g-3 dashboard-stats mb-4" aria-label="Ringkasan data">
        @foreach($stats as $stat)
            <div class="col-6 col-xl-3">
                <a href="{{ route('admin.'.($stat['key'] === 'profil' ? 'profil' : $stat['key']).'.index') }}" class="card admin-card stat-card stat-card-{{ $stat['tone'] }} h-100">
                    <div class="card-body">
                        <div class="stat-card-top">
                            <span class="stat-icon" aria-hidden="true">
                                @switch($stat['key'])
                                    @case('armada')
                                        <svg viewBox="0 0 24 24"><path d="M3 13.5 5 8h14l2 5.5v5h-2v-2H5v2H3v-5Zm3.4-4-1.1 3h13.4l-1.1-3H6.4ZM7 15.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5Zm10 0a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5Z"/></svg>
                                        @break
                                    @case('artikel')
                                        <svg viewBox="0 0 24 24"><path d="M6 3h9l4 4v14H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm8 2v4h4M8 13h8M8 17h8"/></svg>
                                        @break
                                    @case('galeri')
                                        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9" r="1.5"/><path d="m4 17 5-5 3 3 3-4 5 6"/></svg>
                                        @break
                                    @default
                                        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3"/><path d="M5 20v-2a7 7 0 0 1 14 0v2H5Zm14-12h2m-1-1v2"/></svg>
                                @endswitch
                            </span>
                            <span class="stat-arrow" aria-hidden="true">↗</span>
                        </div>
                        <span class="stat-label">{{ $stat['label'] }}</span>
                        <strong class="stat-number">{{ $stat['count'] }}</strong>
                        <span class="stat-caption">{{ $stat['caption'] }}</span>
                    </div>
                </a>
            </div>
        @endforeach
    </section>

    <div class="row g-4 align-items-stretch">
        <section class="col-xl-8" aria-labelledby="recent-fleet-title">
            <div class="card admin-card dashboard-panel h-100">
                <div class="card-header dashboard-panel-header">
                    <div><span class="panel-kicker">ARMADA</span><h2 id="recent-fleet-title">Kendaraan terbaru</h2><p>Data armada yang baru ditambahkan ke website.</p></div>
                    <a href="{{ route('admin.armada.create') }}" class="btn btn-danger dashboard-add-btn">+ Tambah Mobil</a>
                </div>
                <div class="table-responsive">
                    <table class="table dashboard-fleet-table align-middle mb-0">
                        <thead><tr><th class="ps-4">Kendaraan</th><th>Merk</th><th>Harga / hari</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($recentMobils as $mobil)
                                <tr>
                                    <td class="ps-4"><div class="fleet-identity"><img src="{{ asset($mobil->gambar) }}" alt=""><span><strong>{{ $mobil->nama_mobil }}</strong><small>Tahun {{ $mobil->tahun }}</small></span></div></td>
                                    <td>{{ $mobil->merk }}</td>
                                    <td class="fleet-price">Rp{{ number_format((float)$mobil->harga_per_hari, 0, ',', '.') }}<small>/ hari</small></td>
                                    <td><span class="fleet-status {{ strtolower($mobil->status) === 'tersedia' ? 'is-available' : 'is-rented' }}">{{ $mobil->status }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-secondary py-5">Belum ada data armada.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer dashboard-panel-footer"><a href="{{ route('admin.armada.index') }}">Lihat semua armada <span aria-hidden="true">→</span></a></div>
            </div>
        </section>

        <section class="col-xl-4" aria-labelledby="quick-actions-title">
            <div class="card admin-card dashboard-panel dashboard-quick-panel h-100">
                <div class="card-header dashboard-panel-header"><div><span class="panel-kicker">AKSES CEPAT</span><h2 id="quick-actions-title">Kelola website</h2><p>Pilih tindakan yang ingin dilakukan.</p></div></div>
                <div class="list-group list-group-flush dashboard-shortcuts">
                    @foreach($shortcuts as $shortcut)
                        <a href="{{ route($shortcut['route']) }}" class="list-group-item list-group-item-action">
                            <span class="shortcut-symbol" aria-hidden="true">{{ $shortcut['symbol'] }}</span>
                            <span class="shortcut-copy"><strong>{{ $shortcut['label'] }}</strong><small>{{ $shortcut['description'] }}</small></span>
                            <span class="shortcut-arrow" aria-hidden="true">→</span>
                        </a>
                    @endforeach
                </div>
                <div class="dashboard-report-note"><span class="report-note-mark">PDF</span><div><strong>Perlu laporan armada?</strong><a href="{{ route('admin.laporan.armada') }}">Cetak atau unduh laporan <span aria-hidden="true">→</span></a></div></div>
            </div>
        </section>
    </div>
</div>
@endsection
