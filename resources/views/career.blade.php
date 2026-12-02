@extends('layouts.app')

@section('title', 'Karir | PT Star Parts Motor')
@section('description', 'Bergabunglah dengan tim Star Parts Motor. Lihat peluang karir terbaru dan kirimkan lamaran Anda.')

@section('content')
<section class="section section-light">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-kicker">CAREER</div>
            <h2 class="section-title">Bergabung<span>Bersama Kami</span></h2>
            <p class="section-description">Star Parts Motor selalu mencari talenta yang berkualitas, integritas, dan profesional untuk tumbuh bersama dalam industri otomotif.</p>
        </div>
        <div class="about-grid" style="margin-top:40px;">
            <div class="about-content" data-aos="fade-right">
                <h3 style="font-size:28px;font-weight:800;margin-bottom:16px;">Peluang Karir</h3>
                <p style="color:var(--spm-text-soft);line-height:1.8;margin-bottom:24px;">
                    Kami membuka kesempatan bagi Anda yang memiliki semangat, dedikasi, dan kemampuan untuk berkontribusi pada pertumbuhan bisnis distribusi produk otomotif kami.
                </p>
                <div style="margin-bottom:24px;">
                    <div style="color:var(--spm-text-soft);font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:8px;">Posisi yang Terbuka</div>
                    <ul style="color:var(--spm-text);font-size:14px;line-height:2;margin:0;padding-left:18px;">
                        <li>Sales & Marketing</li>
                        <li>Gudang & Logistik</li>
                        <li>Customer Service</li>
                        <li>Administrasi & Keuangan</li>
                    </ul>
                </div>
                <a href="mailto:hrd@starpartsmotor.com" class="btn btn-primary">Kirim Lamaran<i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="about-image-wrap" data-aos="fade-left">
                <div class="about-image">
                    <img src="{{ asset('uploads/general/gedung-star-parts-motor.webp') }}" alt="Karir Star Parts Motor" loading="lazy">
                </div>
                <div class="about-badge"><strong>Jawa Barat</strong><span>Area Kerja</span></div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-kicker">MENGAPA BERGABUNG</div>
            <h2 class="section-title">Manfaat<span>Bekerja di Star Parts</span></h2>
        </div>
        <div class="features-grid" style="margin-top:30px;">
            <article class="feature-card" data-aos="fade-up" data-aos-delay="50">
                <div class="feature-icon"><i class="fa-solid fa-money-bill-wave"></i></div>
                <h3 class="feature-title">Upah Kompetitif</h3>
                <p class="feature-description">Gaji dan tunjangan yang layak dengan kinerja Anda.</p>
            </article>
            <article class="feature-card" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-icon"><i class="fa-solid fa-user-graduate"></i></div>
                <h3 class="feature-title">Pengembangan SDM</h3>
                <p class="feature-description">Pelatihan dan pengembangan karir yang berkelanjutan.</p>
            </article>
            <article class="feature-card" data-aos="fade-up" data-aos-delay="150">
                <div class="feature-icon"><i class="fa-solid fa-heart"></i></div>
                <h3 class="feature-title">Lingkungan Kerja</h3>
                <p class="feature-description">Atmosfer kerja yang nyaman, integritas, dan profesional.</p>
            </article>
        </div>
    </div>
</section>
@endsection
