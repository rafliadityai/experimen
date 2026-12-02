@extends('layouts.app')

@section('title', 'Tentang Kami | PT Star Parts Motor')
@section('description', 'PT Star Parts Motor distributor profesional ban luar, ban dalam, dan spareparts kendaraan roda dua serta roda empat.')
@section('og_image')
    <meta property="og:image" content="{{ asset('uploads/general/gedung-star-parts-motor.webp') }}">
    <meta property="og:image:alt" content="Tentang Star Parts Motor">
@endsection
@section('twitter_image')
    <meta name="twitter:image" content="{{ asset('uploads/general/gedung-star-parts-motor.webp') }}">
@endsection

@section('content')
<section class="section section-light">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-kicker">TENTANG KAMI</div>
            <h2 class="section-title">Tentang<span>Star Parts Motor</span></h2>
            <p class="section-description">Distributor profesional produk otomotif berkualitas sejak 2005, dipercaya oleh PT Suryaraya Rubberindo Industries (SRI) untuk mendistribusikan produk FDR di area Jawa Barat Bagian Selatan.</p>
        </div>
        <div class="about-grid" style="margin-top:40px;">
            <div class="about-content" data-aos="fade-right">
                <h3 style="font-size:28px;font-weight:800;margin-bottom:16px;">Sejarah Perusahaan</h3>
                <p style="color:var(--spm-text-soft);line-height:1.8;margin-bottom:24px;">
                    PT STAR PARTS MOTOR merupakan distributor profesional yang bergerak di bidang penyediaan ban luar, ban dalam, serta spareparts kendaraan roda dua (2W) dan roda empat (4W). Berdiri sejak 19 September 2005 di Jalan Raya Holis, kami saat ini dipercaya oleh PT Suryaraya Rubberindo Industries (SRI) untuk mendistribusikan produk FDR di area Jawa Barat Bagian Selatan, meliputi Bandung, Garut, Tasikmalaya, Ciamis, Pangandaran, hingga Sukabumi.
                </p>
                <p style="color:var(--spm-text-soft);line-height:1.8;margin-bottom:24px;">
                    Seiring dengan pesatnya peningkatan permintaan dari mitra bisnis, operasional kami sempat berpindah ke kawasan Pergudangan Cibolerang guna mengakomodasi kapasitas yang lebih besar. Kini, Star Parts Motor berdiri kokoh di fasilitas gedung baru yang beralamat di Jalan Soekarno Hatta No. 159 A, Babakan Ciparay, Kota Bandung.
                </p>
                <a href="{{ route('contact') }}" class="btn btn-primary">Hubungi Kami<i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="about-image-wrap" data-aos="fade-left">
                <div class="about-image">
                    <img src="{{ asset('uploads/general/gedung-star-parts-motor.webp') }}" alt="Gedung Star Parts Motor" loading="lazy">
                </div>
                <div class="about-badge"><strong>20+</strong><span>Tahun Pengalaman</span></div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-kicker">VISI & MISI</div>
            <h2 class="section-title">Komitmen<span>Untuk Mitra Bisnis</span></h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:24px;margin-top:30px;">
            <div style="padding:28px;background:#fafafa;border:1px solid rgba(0,0,0,.07);border-radius:16px;">
                <div style="color:var(--spm-red);font-family:var(--spm-font);font-size:12px;font-weight:800;margin-bottom:10px;text-transform:uppercase;letter-spacing:0.16em;">VISI</div>
                <div style="color:var(--spm-text);font-size:16px;font-weight:700;margin-bottom:10px;">Menjadi distribusi sparepart terdepan & terpercaya</div>
                <p style="color:var(--spm-text-soft);font-size:13px;line-height:1.7;margin:0;">Menjadi perusahaan distribusi sparepart kendaraan bermotor yang berkomitmen, terdepan, terpercaya dan berorientasi pada kepuasaan pelanggan.</p>
            </div>
            <div style="padding:28px;background:#fafafa;border:1px solid rgba(0,0,0,.07);border-radius:16px;">
                <div style="color:var(--spm-red);font-family:var(--spm-font);font-size:12px;font-weight:800;margin-bottom:10px;text-transform:uppercase;letter-spacing:0.16em;">MISI</div>
                <div style="color:var(--spm-text);font-size:16px;font-weight:700;margin-bottom:10px;">Kualitas, Kecepatan, dan Pelayanan</div>
                <ul style="color:var(--spm-text-soft);font-size:13px;line-height:1.8;margin:0;padding-left:18px;">
                    <li>Menyediakan produk sparepart kendaraan bermotor yang berkualitas dengan harga kompetitif.</li>
                    <li>Membangun jaringan distribusi yang cepat, tepat, dan menjangkau seluruh wilayah.</li>
                    <li>Memberikan pelayanan terbaik dan solusi bagi pelanggan.</li>
                    <li>Mengembangkan SDM yang berintegritas &amp; profesional.</li>
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection
