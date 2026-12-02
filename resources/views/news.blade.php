@extends('layouts.app')

@section('title', 'Berita & Aktivitas | PT Star Parts Motor')
@section('description', 'Simak aktivitas, informasi produk dan perkembangan terbaru dari Star Parts Motor.')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-kicker">BERITA & AKTIVITAS</div>
            <h2 class="section-title">Update Terbaru<span>Star Parts Motor</span></h2>
            <p class="section-description">Simak aktivitas, informasi produk dan perkembangan terbaru dari Star Parts Motor.</p>
        </div>
        <div class="posts-grid" style="margin-top:30px;">
            <article class="post-card" data-aos="fade-up">
                <a href="#" class="post-image">
                    <img src="https://starpartsmotor.com/uploads/home/strprtsmtr01/beta.starpartsmotor.com/admin/../uploads/posts/promo-efo-kartini_20261023111732_86a34eaf.png" alt="Spesial Hari Kartini: Diskon & Hadiah Langsung Khusus Bikers Perempuan di EFO Bandung!" loading="lazy">
                    <span class="post-category">NEWS</span>
                </a>
                <div class="post-content">
                    <div class="post-date"><i class="fa-regular fa-calendar"></i>13 April 2026</div>
                    <h3 class="post-title"><a href="#">Spesial Hari Kartini: Diskon &amp; Hadiah Langsung Khusus Bikers Perempuan di EFO Bandung!</a></h3>
                    <p class="post-excerpt">Selamat Hari Kartini untuk semua perempuan hebat dan tangguh di jalan raya! 🏍️✨</p>
                </div>
            </article>
            <article class="post-card" data-aos="fade-up">
                <a href="#" class="post-image">
                    <img src="https://starpartsmotor.com/uploads/home/strprtsmtr01/public_html/admin/../uploads/posts/berita-osram_20261103142435_0817f3eb.webp" alt="Tingkatkan Keselamatan dengan OSRAM Trumpet Horn OHT95 Twin Tone yang Bersuara Keras dan Jelas" loading="lazy">
                    <span class="post-category">NEWS</span>
                </a>
                <div class="post-content">
                    <div class="post-date"><i class="fa-regular fa-calendar"></i>23 Februari 2026</div>
                    <h3 class="post-title"><a href="#">Tingkatkan Keselamatan dengan OSRAM Trumpet Horn OHT95 Twin Tone yang Bersuara Keras dan Jelas</a></h3>
                    <p class="post-excerpt">Klakson adalah fitur keselamatan penting di jalan. Pastikan kendaraan Anda dilengkapi dengan OSRAM Trumpet Horn OHT95 Tw...</p>
                </div>
            </article>
        </div>
    </div>
</section>
@endsection
