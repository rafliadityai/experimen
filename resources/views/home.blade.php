@extends('layouts.app')

@section('title', 'PT Star Parts Motor | Distributor Produk Otomotif')
@section('description', 'PT Star Parts Motor sebagai partner distribusi produk otomotif berkualitas untuk kebutuhan bisnis dan kendaraan.')
@section('og_image')
    <meta property="og:image" content="{{ asset('uploads/general/gedung-star-parts-motor.webp') }}">
    <meta property="og:image:alt" content="PT Star Parts Motor | Distributor Produk Otomotif">
    <meta property="og:image:width" content="768">
    <meta property="og:image:height" content="620">
@endsection
@section('twitter_image')
    <meta name="twitter:image" content="{{ asset('uploads/general/gedung-star-parts-motor.webp') }}">
@endsection
@section('body_class', 'home-page')

@section('content')
<!-- HERO -->
<section id="home" class="hero fdr-promo-hero">
    <div class="swiper hero-slider hero-swiper fdr-promo-slider" data-autoplay-delay="4000" data-autoplay-direction="forward" data-initial-slide="5" aria-label="Promosi produk ban FDR">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <a class="fdr-promo-slide-link" href="{{ route('products', ['category' => 'fdr-tire']) }}#product-list" aria-label="Read More: Blaze MP Road" title="Read More: Blaze MP Road">
                    <img src="{{ asset('gambar slide/6.webp') }}" alt="Promosi ban FDR Blaze MP Road" loading="lazy" decoding="async">
                </a>
            </div>
            <div class="swiper-slide">
                <a class="fdr-promo-slide-link" href="{{ route('products', ['category' => 'fdr-tire']) }}#product-list" aria-label="Read More: Blaze MP Road" title="Read More: Blaze MP Road">
                    <img src="{{ asset('gambar slide/5.webp') }}" alt="Promosi ban FDR Blaze MP Road" loading="lazy" decoding="async">
                </a>
            </div>
            <div class="swiper-slide">
                <a class="fdr-promo-slide-link" href="{{ route('products', ['category' => 'fdr-tire']) }}#product-list" aria-label="Read More: Velogrip" title="Read More: Velogrip">
                    <img src="{{ asset('gambar slide/4.webp') }}" alt="Promosi ban FDR Velogrip" loading="lazy" decoding="async">
                </a>
            </div>
            <div class="swiper-slide">
                <a class="fdr-promo-slide-link" href="{{ route('products', ['category' => 'fdr-tire']) }}#product-list" aria-label="Read More: Blaze MP Road" title="Read More: Blaze MP Road">
                    <img src="{{ asset('gambar slide/3.webp') }}" alt="Promosi ban FDR Blaze MP Road" loading="lazy" decoding="async">
                </a>
            </div>
            <div class="swiper-slide">
                <a class="fdr-promo-slide-link" href="{{ route('products', ['category' => 'fdr-tire']) }}#product-list" aria-label="Read More: Blaze MP Tourer" title="Read More: Blaze MP Tourer">
                    <img src="{{ asset('gambar slide/2.webp') }}" alt="Promosi ban FDR Blaze MP Tourer" loading="lazy" decoding="async">
                </a>
            </div>
            <div class="swiper-slide">
                <a class="fdr-promo-slide-link" href="{{ route('products', ['category' => 'fdr-tire']) }}#product-list" aria-label="Read More: Sport XR Evo" title="Read More: Sport XR Evo">
                    <img src="{{ asset('gambar slide/1.webp') }}" alt="Promosi ban FDR Sport XR Evo" fetchpriority="high" loading="eager" decoding="async">
                </a>
            </div>
        </div>
        <div class="swiper-button-prev" aria-label="Slide sebelumnya"></div>
        <div class="swiper-button-next" aria-label="Slide berikutnya"></div>
        <div class="swiper-pagination"></div>
    </div>
    <div class="hero-scroll" aria-hidden="true"><span>Scroll</span><i class="fa-solid fa-chevron-down"></i></div>
</section>

<!-- COMPANY STATS -->
<section class="stats-section">
    <div class="container">
        <div class="stats-wrapper">
            <div class="stat-item" data-aos="fade-up">
                <span class="stat-number" data-counter="20+">20+</span>
                <span class="stat-label">Tahun Pengalaman</span>
            </div>
            <div class="stat-item" data-aos="fade-up">
                <span class="stat-number" data-counter="1000+">1000+</span>
                <span class="stat-label">Mitra Bisnis</span>
            </div>
            <div class="stat-item" data-aos="fade-up">
                <span class="stat-number" data-counter="100+">100+</span>
                <span class="stat-label">Produk</span>
            </div>
            <div class="stat-item" data-aos="fade-up">
                <span class="stat-number" data-counter="Jawa Barat">Jawa Barat</span>
                <span class="stat-label">Area Distribusi</span>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section id="about" class="section">
    <div class="container">
        <div class="about-grid">
            <div class="about-content" data-aos="fade-right">
                <div class="section-kicker">TENTANG KAMI</div>
                <h2 class="about-title">Tentang Star Parts Motor</h2>
                <div class="about-text">
                    PT STAR PARTS MOTOR merupakan distributor profesional yang bergerak di bidang penyediaan ban luar, ban dalam, serta spareparts kendaraan roda dua (2W) dan roda empat (4W). Berdiri sejak 19 September 2005 di Jalan Raya Holis, kami saat ini dipercaya oleh PT Suryaraya Rubberindo Industries (SRI) untuk mendistribusikan produk FDR di area Jawa Barat Bagian Selatan, meliputi Bandung, Garut, Tasikmalaya, Ciamis, Pangandaran, hingga Sukabumi.<br><br>
                    Seiring dengan pesatnya peningkatan permintaan dari mitra bisnis, operasional kami sempat berpindah ke kawasan Pergudangan Cibolerang guna mengakomodasi kapasitas yang lebih besar. Kini, Star Parts Motor berdiri kokoh di fasilitas gedung baru yang beralamat di Jalan Soekarno Hatta No. 159 A, Babakan Ciparay, Kota Bandung.
                </div>
                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;margin-top:28px;">
                    <div style="padding:20px;background:#fafafa;border:1px solid rgba(0,0,0,.07);border-radius:14px;">
                        <div style="color:var(--spm-red);font-family:var(--spm-font);font-size:12px;font-weight:800;margin-bottom:7px;">VISI</div>
                        <div style="color:var(--spm-text-soft);font-size:12px;line-height:1.7;">Menjadi perusahaan distibusi sparepart kendaraan bermotor yang berkomitmen, terdepan, terpercaya dan berorientasi pada kepuasaan pelanggan</div>
                    </div>
                    <div style="padding:20px;background:#fafafa;border:1px solid rgba(0,0,0,.07);border-radius:14px;">
                        <div style="color:var(--spm-red);font-family:var(--spm-font);font-size:12px;font-weight:800;margin-bottom:7px;">MISI</div>
                        <div style="color:var(--spm-text-soft);font-size:12px;line-height:1.7;">1. Menyediakan produk sparepart kendaraan bermotor yang berkualitas dengan harga kompetitif<br>2. Membangun jaringan distribusi yang cepat, tepat, dan menjangkau seluruh wilayah<br>3. Memberikan pelayanan terbaik dan solusi bagi pelanggan<br>4. Mengembangkan SDM yang berintegritas &amp; profesional</div>
                    </div>
                </div>
                <div style="margin-top:28px;">
                    <a href="{{ route('about') }}" class="btn btn-dark">
                        Selengkapnya Tentang Kami<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <div class="about-image-wrap" data-aos="fade-left">
                <div class="about-image">
                    <img src="{{ asset('uploads/general/gedung-star-parts-motor.webp') }}" alt="Tentang Star Parts Motor" loading="lazy">
                </div>
                <div class="about-badge"><strong>20+</strong><span>Tahun Pengalaman</span></div>
            </div>
        </div>
    </div>
</section>

<!-- WHY US -->
<section class="section section-light">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-kicker">MENGAPA KAMI</div>
            <h2 class="section-title">Partner Distribusi yang<span>Siap Mendukung Bisnis Anda</span></h2>
            <p class="section-description">Kami mengutamakan kualitas produk, kecepatan pelayanan dan hubungan bisnis jangka panjang dengan setiap partner.</p>
        </div>
        <div class="features-grid">
            <article class="feature-card" data-aos="fade-up" data-aos-delay="50">
                <div class="feature-icon"><i class="fa-solid fa-network-wired"></i></div>
                <h3 class="feature-title">Jaringan Distribusi</h3>
                <p class="feature-description">Sistem distribusi yang dirancang untuk mendukung kebutuhan partner secara konsisten.</p>
            </article>
            <article class="feature-card" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-icon"><i class="fa-solid fa-certificate"></i></div>
                <h3 class="feature-title">Produk Berkualitas</h3>
                <p class="feature-description">Mendukung kebutuhan otomotif dengan produk yang terkurasi dan terpercaya.</p>
            </article>
            <article class="feature-card" data-aos="fade-up" data-aos-delay="150">
                <div class="feature-icon"><i class="fa-solid fa-truck-fast"></i></div>
                <h3 class="feature-title">Operasional Profesional</h3>
                <p class="feature-description">Proses operasional dan distribusi yang terstruktur untuk kecepatan dan akurasi.</p>
            </article>
        </div>
    </div>
</section>

<!-- LATEST NEWS -->
<section id="news" class="section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-kicker">BERITA & AKTIVITAS</div>
            <h2 class="section-title">Update Terbaru<span>Star Parts Motor</span></h2>
            <p class="section-description">Simak aktivitas, informasi produk dan perkembangan terbaru dari Star Parts Motor.</p>
        </div>
        <div class="posts-grid">
            <article class="post-card" data-aos="fade-up">
                <a href="{{ route('news') }}" class="post-image">
                    <img src="https://starpartsmotor.com/uploads/home/strprtsmtr01/beta.starpartsmotor.com/admin/../uploads/posts/promo-efo-kartini_20261023111732_86a34eaf.png" alt="Spesial Hari Kartini: Diskon & Hadiah Langsung Khusus Bikers Perempuan di EFO Bandung!" loading="lazy">
                    <span class="post-category">NEWS</span>
                </a>
                <div class="post-content">
                    <div class="post-date"><i class="fa-regular fa-calendar"></i>13 April 2026</div>
                    <h3 class="post-title"><a href="{{ route('news') }}">Spesial Hari Kartini: Diskon &amp; Hadiah Langsung Khusus Bikers Perempuan di EFO Bandung!</a></h3>
                    <p class="post-excerpt">Selamat Hari Kartini untuk semua perempuan hebat dan tangguh di jalan raya! 🏍️✨</p>
                    <a href="{{ route('news') }}" class="post-read-more">Baca Selengkapnya<i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </article>
            <article class="post-card" data-aos="fade-up">
                <a href="{{ route('news') }}" class="post-image">
                    <img src="https://starpartsmotor.com/uploads/home/strprtsmtr01/public_html/admin/../uploads/posts/berita-osram_20261103142435_0817f3eb.webp" alt="Tingkatkan Keselamatan dengan OSRAM Trumpet Horn OHT95 Twin Tone yang Bersuara Keras dan Jelas" loading="lazy">
                    <span class="post-category">NEWS</span>
                </a>
                <div class="post-content">
                    <div class="post-date"><i class="fa-regular fa-calendar"></i>23 Februari 2026</div>
                    <h3 class="post-title"><a href="{{ route('news') }}">Tingkatkan Keselamatan dengan OSRAM Trumpet Horn OHT95 Twin Tone yang Bersuara Keras dan Jelas</a></h3>
                    <p class="post-excerpt">Klakson adalah fitur keselamatan penting di jalan. Pastikan kendaraan Anda dilengkapi dengan OSRAM Trumpet Horn OHT95 Tw...</p>
                    <a href="{{ route('news') }}" class="post-read-more">Baca Selengkapnya<i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </article>
        </div>
        <div class="text-center" style="margin-top:35px;">
            <a href="{{ route('news') }}" class="btn btn-outline">Lihat Semua Berita<i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- PARTNER CTA -->
<section class="cta-section">
    <div class="container">
        <div class="cta-inner">
            <div class="cta-content" data-aos="fade-right">
                <h2 class="cta-title">Siap Menjadi<strong>Mitra Star Parts Motor?</strong></h2>
                <p class="cta-text">Mari bangun kerja sama jangka panjang dan tumbuh bersama dalam industri otomotif.</p>
            </div>
            <div class="cta-actions" data-aos="fade-left">
                <a href="https://wa.me/628112103384?text=Halo%20Star%20Parts%20Motor%2C%20saya%20dapat%20nomor%20ini%20dari%20website%20dan%20ingin%20bertanya." target="_blank" rel="noopener noreferrer" class="btn btn-white"><i class="fa-brands fa-whatsapp"></i>Hubungi via WhatsApp</a>
                <a href="{{ route('contact') }}" class="btn btn-dark">Hubungi Kami<i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT QUICK SECTION -->
<section class="section section-light">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info" data-aos="fade-right">
                <div class="section-kicker" style="color:#ff3a3a;">KONTAK</div>
                <h2>Mari Terhubung</h2>
                <p>Hubungi tim Star Parts Motor untuk informasi produk, distribusi maupun peluang kerja sama.</p>
                <div class="contact-list">
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fa-solid fa-location-dot"></i></div>
                        <div class="contact-item-content">
                            <span class="contact-item-label">Alamat</span>
                            <span class="contact-item-value">Jl. Soekarno-Hatta No.159, Babakan Ciparay, Kec. Babakan Ciparay, Kota Bandung, Jawa Barat 40223</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fa-solid fa-phone"></i></div>
                        <div class="contact-item-content">
                            <span class="contact-item-label">Telepon</span>
                            <span class="contact-item-value">+62226036801</span>
                        </div>
                    </div>
                </div>
                <div style="margin-top:28px;">
                    <a href="https://wa.me/628112103384?text=Halo%20Star%20Parts%20Motor%2C%20saya%20dapat%20nomor%20ini%20dari%20website%20dan%20ingin%20bertanya." target="_blank" rel="noopener noreferrer" class="btn btn-primary"><i class="fa-brands fa-whatsapp"></i>Chat WhatsApp</a>
                </div>
            </div>
            <div class="contact-form" data-aos="fade-left">
                <div style="margin-bottom:24px;">
                    <div class="section-kicker">QUICK CONTACT</div>
                    <h3 style="margin-bottom:7px;font-size:26px;font-weight:800;">Butuh Informasi?</h3>
                    <p style="margin:0;color:var(--spm-text-soft);font-size:12px;">Kirim kebutuhan Anda dan tim kami akan menghubungi kembali.</p>
                </div>
                <form action="{{ route('contact.store') }}" method="POST" data-contact-form>
                    @csrf
                    <div aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;">
                        <label for="home_website">Website</label>
                        <input type="text" id="home_website" name="website" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="home_name">Nama *</label>
                            <input type="text" id="home_name" name="name" class="form-control" placeholder="Nama lengkap" required maxlength="150">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="home_company">Perusahaan</label>
                            <input type="text" id="home_company" name="company" class="form-control" placeholder="Nama perusahaan" maxlength="200">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="home_email">Email</label>
                            <input type="email" id="home_email" name="email" class="form-control" placeholder="nama@email.com" maxlength="150">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="home_phone">Nomor WhatsApp</label>
                            <input type="tel" id="home_phone" name="phone" class="form-control" placeholder="08xxxxxxxxxx" maxlength="50">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="home_subject">Subjek</label>
                        <input type="text" id="home_subject" name="subject" class="form-control" placeholder="Kebutuhan / kerja sama / informasi produk" maxlength="255">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="home_message">Pesan *</label>
                        <textarea id="home_message" name="message" class="form-textarea" placeholder="Tuliskan kebutuhan Anda..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Kirim Pesan<i class="fa-solid fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('[data-contact-form]');
    if (!form || form.dataset.ajaxReady === '1') return;
    form.dataset.ajaxReady = '1';
    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (form.dataset.submitting === '1') return;
        form.dataset.submitting = '1';
        const submitButton = form.querySelector('button[type="submit"]');
        const originalButtonHtml = submitButton ? submitButton.innerHTML : '';
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mengirim...';
        }
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            const data = await response.json();
            if (data && data.success) {
                alert(data.message || 'Pesan Anda berhasil dikirim.');
                form.reset();
            } else {
                alert((data && data.message) ? data.message : 'Pesan belum dapat dikirim.');
            }
        } catch (error) {
            console.error('Star Parts Motor contact form:', error);
            alert('Terjadi kesalahan koneksi. Silakan coba lagi.');
        } finally {
            form.dataset.submitting = '0';
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.innerHTML = originalButtonHtml;
            }
        }
    });
});
</script>
@endsection
