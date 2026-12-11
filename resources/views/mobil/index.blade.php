@extends('layout.app')
@section('title', 'Pilihan Armada - Kholik Rent Car')
@section('content')
<section class="fleet-section">
    <div class="container py-5">
        <a href="{{ route('home') }}" class="btn btn-danger fleet-home-button mb-4">&larr; Kembali ke Home</a>
        <div class="fleet-heading">
            <div>
                <span class="fleet-eyebrow">KHOLIK RENT CAR</span>
                <h1>Pilihan Armada</h1>
                <p>Pilih mobil yang sesuai untuk perjalanan Anda.</p>
            </div>
            <span class="fleet-total">{{ $mobils->total() }} pilihan mobil</span>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 fleet-grid">
            @forelse ($mobils as $mobil)
                <div class="col">
                    <article class="card fleet-card h-100">
                        <div class="fleet-image-box">
                            <img src="{{ asset($mobil->gambar) }}" alt="{{ $mobil->nama_mobil }}" loading="lazy">
                        </div>
                        <div class="card-body d-flex flex-column">
                            <span class="badge fleet-status {{ $mobil->status === 'Tersedia' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $mobil->status }}</span>
                            <h2 class="fleet-name">{{ $mobil->nama_mobil }}</h2>
                            <p class="fleet-description">{{ $mobil->deskripsi }}</p>
                            <p class="fleet-specs">{{ $mobil->merk }} <span>·</span> {{ $mobil->tahun }} <span>·</span> {{ $mobil->transmisi }}</p>
                            <p class="fleet-price mt-auto">Rp{{ number_format((float) $mobil->harga_per_hari, 0, ',', '.') }} <span>/ hari</span></p>
                            <a href="{{ route('armada.show', $mobil) }}" class="btn fleet-detail-button">Detail Mobil</a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-info mb-0">Data armada belum tersedia.</div></div>
            @endforelse
        </div>

        @if ($mobils->hasPages())
            <div class="fleet-pagination">
                <p>Menampilkan {{ $mobils->firstItem() }}–{{ $mobils->lastItem() }} dari {{ $mobils->total() }} kendaraan</p>
                {{ $mobils->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</section>
@endsection
