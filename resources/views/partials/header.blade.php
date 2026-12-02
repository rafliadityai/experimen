<!-- TOP INFORMATION BAR -->
<div class="top-bar">
    <div class="container">
        <div class="top-bar-left">
        </div>
        <div class="top-bar-right">
            <a class="top-bar-item" href="tel:+62226036801">
                <i class="fa-solid fa-phone"></i>
                +62226036801
            </a>
        </div>
    </div>
</div>

<!-- MAIN HEADER -->
<header id="site-header" class="main-header">
    <div class="container navbar">
        <a href="{{ route('home') }}" class="brand-logo brand-logo-compact" aria-label="PT Star Parts Motor">
            <img class="brand-logo-image brand-logo-header-image" src="{{ asset('uploads/general/star-parts-motor-logo-compact.webp') }}" alt="PT Star Parts Motor" width="220" height="35" fetchpriority="high" decoding="async">
        </a>

        <nav class="desktop-navigation" aria-label="Navigasi utama">
            <div class="navigation-list">
                <div class="navigation-item {{ request()->routeIs('home') ? 'active' : '' }}">
                    <a href="{{ route('home') }}" class="navigation-link"><span>HOME</span></a>
                </div>
                <div class="navigation-item {{ request()->routeIs('about') ? 'active' : '' }}">
                    <a href="{{ route('about') }}" class="navigation-link"><span>ABOUT US</span></a>
                </div>
                <div class="navigation-item has-dropdown fdr-mega-parent {{ request()->routeIs('products') ? 'active' : '' }}">
                    <a href="{{ route('products') }}" class="navigation-link"><span>PRODUCT</span><i class="fa-solid fa-chevron-down dropdown-icon"></i></a>
                    <div class="fdr-mega-menu" aria-label="Menu produk">
                        <div class="fdr-mega-menu-grid">
                            <section class="fdr-mega-column fdr-mega-search-column">
                                <h2>SEARCH</h2>
                                <form class="fdr-mega-search-form" action="{{ route('products') }}" method="get" role="search">
                                    <label class="sr-only" for="fdr-mega-search">Cari produk otomotif</label>
                                    <input id="fdr-mega-search" type="search" name="q" placeholder="Cari ban atau lampu..." autocomplete="off">
                                    <button type="submit" aria-label="Cari produk"><i class="fa-solid fa-magnifying-glass"></i></button>
                                </form>
                                <a class="fdr-mega-link" href="{{ route('products', ['browse' => 'function']) }}#product-list"><span>By Function</span><i class="fa-solid fa-chevron-right"></i></a>
                                <a class="fdr-mega-link" href="{{ route('products', ['browse' => 'size']) }}#catalog"><span>By Size</span><i class="fa-solid fa-chevron-right"></i></a>
                                <p class="fdr-mega-note">Cari produk berdasarkan nama, fungsi, atau informasi ukuran yang tercantum.</p>
                            </section>
                            <section class="fdr-mega-column fdr-mega-browse-column">
                                <h2>BROWSE</h2>
                                <a class="fdr-mega-link" href="{{ route('products', ['browse' => 'all']) }}#product-list"><span>All Tire</span><i class="fa-solid fa-chevron-right"></i></a>
                                <a class="fdr-mega-link" href="{{ route('products', ['browse' => 'inner']) }}#product-list"><span>Inner Tire</span><i class="fa-solid fa-chevron-right"></i></a>
                                <a class="fdr-mega-view-all" href="{{ route('products', ['browse' => 'all']) }}#product-list">Lihat seluruh katalog <i class="fa-solid fa-arrow-right"></i></a>
                            </section>
                            <section class="fdr-mega-column fdr-mega-type-column" aria-label="Jenis produk">
                                <div class="fdr-mega-column-spacer" aria-hidden="true"></div>
                                <a class="fdr-mega-link" href="{{ route('products', ['browse' => 'tubetype']) }}#product-list"><span>Tubetype Tire</span><i class="fa-solid fa-chevron-right"></i></a>
                                <a class="fdr-mega-link" href="{{ route('products', ['browse' => 'tubeless']) }}#product-list"><span>Tubeless Tire</span><i class="fa-solid fa-chevron-right"></i></a>
                                <div class="osram-mega-divider"><span>LIGHTING</span></div>
                                <a class="fdr-mega-link osram-mega-link osram-mega-logo-link" href="{{ route('products', ['category' => 'osram']) }}#product-list"><span><img src="{{ asset('uploads/general/logo-osram.webp') }}" alt="OSRAM" loading="lazy"><small>Automotive Lighting</small></span><i class="fa-solid fa-chevron-right"></i></a>
                            </section>
                            <section class="fdr-mega-column fdr-mega-brands-column" aria-label="Lini produk FDR">
                                <h2>PILIH LINI PRODUK</h2>
                                <div class="fdr-mega-brand-grid">
                                    <a class="fdr-brand-card fdr-brand-tire" href="{{ route('products', ['category' => 'fdr-tire']) }}#product-list">
                                        <img src="{{ asset('uploads/general/fdr-tire-logo-white.webp') }}" alt="FDR Tire" loading="lazy">
                                        <span>FDR TIRE</span><i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                    <a class="fdr-brand-card fdr-brand-ultimate" href="{{ route('products', ['category' => 'fdr-ultimate']) }}#product-list">
                                        <img src="{{ asset('uploads/general/fdr-tire-logo-white.webp') }}" alt="FDR" loading="lazy">
                                        <span>ULTIMATE</span><i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                    <a class="fdr-brand-card fdr-brand-champion" href="{{ route('products', ['category' => 'fdr-champion']) }}#product-list">
                                        <img src="{{ asset('uploads/general/fdr-tire-logo-white.webp') }}" alt="FDR" loading="lazy">
                                        <span>CHAMPION</span><i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
                <div class="navigation-item {{ request()->routeIs('news') ? 'active' : '' }}">
                    <a href="{{ route('news') }}" class="navigation-link"><span>NEWS</span></a>
                </div>
                <div class="navigation-item {{ request()->routeIs('career') ? 'active' : '' }}">
                    <a href="{{ route('career') }}" class="navigation-link"><span>CAREER</span></a>
                </div>
                <div class="navigation-item {{ request()->routeIs('contact') ? 'active' : '' }}">
                    <a href="{{ route('contact') }}" class="navigation-link"><span>CONTACT</span></a>
                </div>
            </div>
        </nav>

        <div class="navbar-actions">
            <a href="http://bengkelku.online/" class="navbar-partner-button" aria-label="Ingin Menjadi Mitra Dengan Kami?" title="Ingin Menjadi Mitra Dengan Kami?">
                <i class="fa-solid fa-handshake-angle" aria-hidden="true"></i>
                <span>Ingin Menjadi Mitra Dengan Kami?</span>
            </a>
            <a href="{{ route('contact') }}" class="navbar-contact-button">
                <span class="navbar-contact-icon" aria-hidden="true"><i class="fa-solid fa-arrow-right"></i></span>
                <span class="navbar-contact-text"><small>HUBUNGI</small><strong>Hubungi Kami</strong></span>
            </a>
            <button type="button" class="mobile-menu-toggle" id="mobile-menu-toggle" aria-label="Buka menu" aria-controls="mobile-navigation" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<!-- MOBILE NAVIGATION -->
<div class="mobile-menu" id="mobile-navigation" aria-hidden="true">
    <div class="mobile-menu-header">
        <div class="mobile-menu-brand mobile-menu-brand-compact">
            <img class="brand-logo-image brand-logo-header-image" src="{{ asset('uploads/general/star-parts-motor-logo-compact.webp') }}" alt="PT Star Parts Motor" width="200" height="32" decoding="async">
        </div>
        <button type="button" class="mobile-menu-close" id="mobile-navigation-close" aria-label="Tutup menu">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <div class="mobile-menu-content">
        <nav class="mobile-navigation" aria-label="Navigasi mobile">
            <div class="mobile-navigation-item {{ request()->routeIs('home') ? 'active' : '' }}">
                <div class="mobile-navigation-main">
                    <a href="{{ route('home') }}" class="mobile-navigation-link">HOME</a>
                </div>
            </div>
            <div class="mobile-navigation-item {{ request()->routeIs('about') ? 'active' : '' }}">
                <div class="mobile-navigation-main">
                    <a href="{{ route('about') }}" class="mobile-navigation-link">ABOUT US</a>
                </div>
            </div>
            <div class="mobile-navigation-item {{ request()->routeIs('products') ? 'active' : '' }}">
                <div class="mobile-navigation-main">
                    <a href="{{ route('products') }}" class="mobile-navigation-link">PRODUCT</a>
                    <button type="button" class="mobile-submenu-toggle" aria-label="Buka submenu PRODUCT" aria-expanded="false"><i class="fa-solid fa-chevron-down"></i></button>
                </div>
                <div class="mobile-submenu">
                    <div class="mobile-fdr-browse-links" aria-label="Browse produk">
                        <a href="{{ route('products', ['browse' => 'all']) }}#product-list">All Tire <i class="fa-solid fa-chevron-right"></i></a>
                        <a href="{{ route('products', ['browse' => 'inner']) }}#product-list">Inner Tire <i class="fa-solid fa-chevron-right"></i></a>
                        <a href="{{ route('products', ['browse' => 'tubetype']) }}#product-list">Tubetype Tire <i class="fa-solid fa-chevron-right"></i></a>
                        <a href="{{ route('products', ['browse' => 'tubeless']) }}#product-list">Tubeless Tire <i class="fa-solid fa-chevron-right"></i></a>
                        <a class="mobile-osram-logo-link" href="{{ route('products', ['category' => 'osram']) }}#product-list"><span><img src="{{ asset('uploads/general/logo-osram.webp') }}" alt="OSRAM" loading="lazy"><small>Automotive Lighting</small></span><i class="fa-solid fa-chevron-right"></i></a>
                    </div>
                    <div class="mobile-fdr-brand-grid" aria-label="Pilih lini produk FDR">
                        <a class="fdr-brand-card fdr-brand-tire" href="{{ route('products', ['category' => 'fdr-tire']) }}#product-list"><img src="{{ asset('uploads/general/fdr-tire-logo-white.webp') }}" alt="FDR Tire" loading="lazy"><span>FDR TIRE</span><i class="fa-solid fa-arrow-right"></i></a>
                        <a class="fdr-brand-card fdr-brand-ultimate" href="{{ route('products', ['category' => 'fdr-ultimate']) }}#product-list"><img src="{{ asset('uploads/general/fdr-tire-logo-white.webp') }}" alt="FDR" loading="lazy"><span>ULTIMATE</span><i class="fa-solid fa-arrow-right"></i></a>
                        <a class="fdr-brand-card fdr-brand-champion" href="{{ route('products', ['category' => 'fdr-champion']) }}#product-list"><img src="{{ asset('uploads/general/fdr-tire-logo-white.webp') }}" alt="FDR" loading="lazy"><span>CHAMPION</span><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <a href="{{ route('products') }}" class="mobile-submenu-link mobile-submenu-all"><i class="fa-solid fa-layer-group"></i>Semua Produk</a>
                </div>
            </div>
            <div class="mobile-navigation-item {{ request()->routeIs('news') ? 'active' : '' }}">
                <div class="mobile-navigation-main"><a href="{{ route('news') }}" class="mobile-navigation-link">NEWS</a></div>
            </div>
            <div class="mobile-navigation-item {{ request()->routeIs('career') ? 'active' : '' }}">
                <div class="mobile-navigation-main"><a href="{{ route('career') }}" class="mobile-navigation-link">CAREER</a></div>
            </div>
            <div class="mobile-navigation-item {{ request()->routeIs('contact') ? 'active' : '' }}">
                <div class="mobile-navigation-main"><a href="{{ route('contact') }}" class="mobile-navigation-link">CONTACT</a></div>
            </div>
            <div class="cta-actions">
                <a href="https://wa.me/628112103384?text=Halo%20Star%20Parts%20Motor%2C%20saya%20dapat%20nomor%20ini%20dari%20website%20dan%20ingin%20bertanya." target="_blank" rel="noopener noreferrer" class="btn btn-outline"><i class="fa-brands fa-whatsapp"></i>WhatsApp</a>
                <a href="http://bengkelku.online/" class="btn btn-outline mobile-partner-cta"><i class="fa-solid fa-handshake-angle" aria-hidden="true"></i>Ingin Menjadi Mitra Dengan Kami?<i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                <a href="{{ route('contact') }}" class="btn btn-primary">Hubungi Kami<i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </nav>
    </div>
</div>

<div class="mobile-menu-overlay" id="mobile-nav-overlay" aria-hidden="true"></div>

<a href="https://wa.me/628112103384?text=Halo%20Star%20Parts%20Motor%2C%20saya%20dapat%20nomor%20ini%20dari%20website%20dan%20ingin%20bertanya." target="_blank" rel="noopener noreferrer" class="sticky-wa-button" aria-label="Chat WhatsApp Star Parts Motor" title="Hubungi kami via WhatsApp"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i><span>WhatsApp</span></a>

<style>
.sticky-wa-button{position:fixed!important;right:24px!important;bottom:24px!important;z-index:99999!important;display:inline-flex!important;align-items:center!important;gap:10px!important;height:48px!important;padding:0 20px!important;background-color:#25D366!important;color:#ffffff!important;border-radius:999px!important;font-size:14px!important;font-weight:700!important;text-decoration:none!important;box-shadow:0 8px 24px rgba(37,211,102,0.35)!important}
.sticky-wa-button i{font-size:22px!important;line-height:1!important}
</style>
