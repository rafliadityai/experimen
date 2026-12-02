<!-- FOOTER -->
<footer class="site-footer" id="site-footer">
    <div class="footer-main">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-company">
                    <div class="footer-logo">
                        <a href="{{ route('home') }}" aria-label="PT Star Parts Motor">
                            <img src="{{ asset('uploads/general/star-parts-motor-logo.png') }}" alt="PT Star Parts Motor" loading="lazy">
                        </a>
                    </div>
                    <p class="footer-description">Distributor dan partner distribusi produk otomotif berkualitas.</p>
                    <div class="footer-social">
                        <a href="https://www.facebook.com/starpartsjabar" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/starparts_jabar/?hl=en" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="https://youtube.com/@starpartsmotorjawabarat7986?si=WBnpimqLeKHqQqQz" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                        <a href="https://www.tiktok.com/@starpartsmotor?is_from_webapp=1&sender_device=pc" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3 class="footer-title">QUICK LINKS</h3>
                    <nav class="footer-links" aria-label="Quick links">
                        <a href="{{ route('home') }}">HOME</a>
                        <a href="{{ route('about') }}">ABOUT US</a>
                        <a href="{{ route('products') }}">PRODUCT</a>
                        <a href="{{ route('news') }}">NEWS</a>
                        <a href="{{ route('career') }}">CAREER</a>
                        <a href="{{ route('contact') }}">CONTACT</a>
                    </nav>
                </div>
                <div class="footer-column">
                    <h3 class="footer-title">PRODUK</h3>
                    <nav class="footer-links" aria-label="Produk">
                        <a href="{{ route('products', ['category' => 'ban-motor-fdr']) }}">Ban Motor FDR</a>
                        <a href="{{ route('products', ['category' => 'fdr-champion']) }}">FDR Champion</a>
                        <a href="{{ route('products', ['category' => 'fdr-ultimate']) }}">FDR Ultimate</a>
                        <a href="{{ route('products', ['category' => 'lampu-osram']) }}">Lampu OSRAM</a>
                        <a href="{{ route('products', ['category' => 'fdr-tire']) }}">FDR Tire</a>
                        <a href="{{ route('products', ['category' => 'tayori']) }}">Tayori</a>
                    </nav>
                </div>
                <div class="footer-column">
                    <h3 class="footer-title">HUBUNGI KAMI</h3>
                    <div class="footer-contact-list">
                        <div class="footer-contact-item">
                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                            <span>Jl. Soekarno-Hatta No.159, Babakan Ciparay, Kec. Babakan Ciparay, Kota Bandung, Jawa Barat 40223</span>
                        </div>
                        <div class="footer-contact-item">
                            <i class="fa-solid fa-phone" aria-hidden="true"></i>
                            <a href="tel:+62226036801">+62226036801</a>
                        </div>
                        <div class="footer-contact-item">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            <a href="https://wa.me/628112103384?text=Halo%20Star%20Parts%20Motor%2C%20saya%20dapat%20nomor%20ini%20dari%20website%20dan%20ingin%20bertanya." target="_blank" rel="noopener noreferrer">WhatsApp</a>
                        </div>
                    </div>
                    <a href="https://wa.me/628112103384?text=Halo%20Star%20Parts%20Motor%2C%20saya%20dapat%20nomor%20ini%20dari%20website%20dan%20ingin%20bertanya." target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm" style="margin-top:20px;"><i class="fa-brands fa-whatsapp"></i>Chat Sekarang</a>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-inner">
                <p class="footer-copyright">© PT Star Parts Motor 2026</p>
                <div class="footer-bottom-links">
                    <a href="{{ route('privacy') }}">Privacy Policy</a>
                    <a href="{{ route('terms') }}">Terms & Conditions</a>
                </div>
            </div>
        </div>
    </div>
</footer>
