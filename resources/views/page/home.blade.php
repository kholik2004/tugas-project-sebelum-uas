@extends('layout.app')
@section('title', 'Kholik Rent Car | Rental Mobil')
@section('content')
<section class="rental-hero">
    <div class="hero-red">
        <div class="hero-inner container">
            <div class="hero-headline">
                <h1><span>Kholik<br>Rent Car</span><i aria-hidden="true"></i><strong>Self Driver<br>&amp; With Driver</strong></h1>
            </div>
            <img class="hero-cars" src="{{ asset('images/hero-brio-avanza.png') }}" alt="Honda Brio RS oranye dan Toyota Avanza putih">
        </div>
    </div>
    <div class="hero-yellow">
        <div class="container yellow-inner">
            <a class="whatsapp-contact" href="https://wa.me/6285161342107" target="_blank" rel="noopener noreferrer" aria-label="Hubungi Kholik Rent Car melalui WhatsApp">
                <span class="whatsapp-icon">☏</span>
                <span>Telp/Wa:<strong>0851 6134 2107</strong></span>
            </a>
        </div>
    </div>
</section>

<section class="welcome-section container" id="keunggulan">
    <div class="welcome-copy">
        <span>Selamat Datang</span>
        <h2>Kholik Rent Car</h2>
        <h3>Self Driver &amp; With Driver</h3>
        <a href="{{ route('profile') }}" class="round-down">Lihat Profile</a>
    </div>
    <div class="feature-grid">
        <article class="feature-card">
            <span class="feature-icon">✓</span>
            <h4>Proses Mudah &amp; Cepat</h4>
            <p>Persyaratan mudah dan ringan, bisa dilakukan secara online.</p>
        </article>
        <article class="feature-card">
            <span class="feature-icon">◉</span>
            <h4>Ramah &amp; Responsive</h4>
            <p>Fast response untuk pemesanan dan pertanyaan Anda.</p>
        </article>
        <article class="feature-card">
            <span class="feature-icon">▱</span>
            <h4>Kondisi Mobil Terawat</h4>
            <p>Semua unit selalu dalam kondisi prima dan siap digunakan.</p>
        </article>
    </div>
</section>
@endsection

