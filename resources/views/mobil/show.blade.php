@extends('layout.app')
@section('title', $mobil->nama_mobil . ' - Kholik Rent Car')
@section('content')
@php
    $bookingText = urlencode("Halo Kholik Rent Car, saya ingin booking {$mobil->nama_mobil}");
@endphp
<section class="container py-5">
    <a href="{{ route('armada') }}" class="btn btn-danger mb-4">← Kembali ke Armada</a>
    <div class="row g-4 align-items-start">
        <div class="col-lg-7">
            <img src="{{ asset($mobil->gambar) }}" alt="{{ $mobil->nama_mobil }}" class="car-detail-image">
        </div>
        <div class="col-lg-5">
            <span class="badge {{ $mobil->status === 'Tersedia' ? 'text-bg-success' : 'text-bg-secondary' }} mb-2">{{ $mobil->status }}</span>
            <h1 class="fw-bold">{{ $mobil->nama_mobil }}</h1>
            <p class="lead">{{ $mobil->deskripsi }}</p>
            <p><strong>Merk:</strong> {{ $mobil->merk }}</p>
            <p><strong>Tahun:</strong> {{ $mobil->tahun }}</p>
            <p><strong>Transmisi:</strong> {{ $mobil->transmisi }}</p>
            <p class="fs-4 fw-bold">Rp{{ number_format((float) $mobil->harga_per_hari, 0, ',', '.') }} <span class="fs-6 fw-normal text-secondary">/ hari</span></p>

            <div class="booking-box mt-4 p-4 rounded-3">
                <p class="mb-3 text-secondary">Tertarik menyewa mobil ini? Hubungi kami untuk booking.</p>
                <a href="https://wa.me/6285161342107?text={{ $bookingText }}" class="btn btn-danger btn-lg w-100 fw-bold" target="_blank" rel="noopener noreferrer">Booking Now</a>
            </div>
        </div>
    </div>
</section>
@endsection
