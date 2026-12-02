@extends('layouts.app')

@section('title', 'Hubungi Kami | PT Star Parts Motor')
@section('description', 'Hubungi tim Star Parts Motor untuk informasi produk, distribusi maupun peluang kerja sama.')

@section('content')
<section class="section section-light">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info" data-aos="fade-right">
                <div class="section-kicker" style="color:#ff3a3a;">KONTAK</div>
                <h2 style="font-size:clamp(30px,4vw,48px);font-weight:800;margin-bottom:17px;line-height:1.2;">Mari Terhubung</h2>
                <p style="color:var(--spm-text-soft);font-size:15px;line-height:1.8;max-width:680px;margin:0 auto;">Hubungi tim Star Parts Motor untuk informasi produk, distribusi maupun peluang kerja sama.</p>
                <div class="contact-list" style="margin-top:28px;">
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
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fa-brands fa-whatsapp"></i></div>
                        <div class="contact-item-content">
                            <span class="contact-item-label">WhatsApp</span>
                            <span class="contact-item-value">08112103384</span>
                        </div>
                    </div>
                </div>
                <div style="margin-top:28px;">
                    <a href="https://wa.me/628112103384?text=Halo%20Star%20Parts%20Motor%2C%20saya%20dapat%20nomor%20ini%20dari%20website%20dan%20ingin%20bertanya." target="_blank" rel="noopener noreferrer" class="btn btn-primary"><i class="fa-brands fa-whatsapp"></i>Chat WhatsApp</a>
                    <a href="https://maps.app.goo.gl/eQotp7DvK8Q4Pqko8" target="_blank" rel="noopener noreferrer" class="btn btn-outline" style="margin-left:12px;">Buka Google Maps<i class="fa-solid fa-arrow-up-right-from-square"></i></a>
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
