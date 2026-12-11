@extends('layout.app')

@section('title', 'Kontak - Kholik Rent Car')

@section('content')
<section class="contact-page">
    <div class="contact-panel">
        <div class="contact-photo">
            <img src="{{ asset('images/profile-cars.png') }}" alt="Armada Kholik Rent Car">
            <div class="contact-photo-caption"><strong>KHOLIK RENT CAR</strong><span>Self Driver &amp; With Driver</span></div>
        </div>
        <div class="contact-card">
            <h1>Hubungi Kami</h1>
            <p class="contact-intro">Untuk informasi pemesanan dan reservasi di Jasa Rental Mobil Tangerang “Kholik Rent Car”</p>

            <div class="contact-address">
                <h2>Alamat:</h2>
                <p>Jl. H. Nasa Syamsudin No.04, Kedaung, Pamulang, Kota Tangerang Selatan 15415</p>
            </div>

            <div class="contact-details">
                <h2>Kontak:</h2>
            <a class="contact-row" href="tel:+6285161342107">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.56 3.58.56a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.19 2.46.56 3.58a1 1 0 0 1-.25 1.01z"/></svg>
                <span>0851 6134 2107</span>
            </a>
            <a class="contact-row" href="https://wa.me/6285161342107" target="_blank" rel="noopener noreferrer">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.52 3.48A11.8 11.8 0 0 0 12.1 0C5.55 0 .22 5.33.22 11.88c0 2.1.55 4.15 1.6 5.96L.12 24l6.31-1.65a11.9 11.9 0 0 0 5.67 1.44h.01c6.55 0 11.88-5.33 11.89-11.88a11.8 11.8 0 0 0-3.48-8.43ZM12.1 21.77a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.75.98 1-3.66-.24-.38a9.86 9.86 0 1 1 8.38 4.65Zm5.41-7.39c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.47-.89-.8-1.49-1.78-1.66-2.08-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.79.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.1 3.2 5.08 4.49.71.31 1.27.5 1.7.64.72.23 1.37.2 1.89.12.58-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.13-.27-.2-.57-.35Z"/></svg>
                <span>0851 6134 2107</span>
            </a>
            <a class="contact-row" href="mailto:rgrentcar@gmail.com">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5-8-5V6l8 5 8-5v2Zm0 10H4V9.4l8 5 8-5V18Z"/></svg>
                <span>kholiknur813@gmail.com</span>
            </a>
            </div>
        </div>
    </div>
</section>
@endsection
