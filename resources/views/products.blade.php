@extends('layouts.app')

@section('title', 'Produk | PT Star Parts Motor')
@section('description', 'Katalog produk otomotif ban luar, ban dalam, spareparts, dan lampu dari FDR dan OSRAM.')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-header section-header-left" style="margin-bottom:30px;" data-aos="fade-up">
            <div class="section-kicker">PRODUK</div>
            <h2 class="section-title" style="font-size:clamp(24px,4vw,36px);">Katalog<span>Produk Otomotif</span></h2>
            <p class="section-description" style="margin-left:0;text-align:left;">Ban luar, ban dalam, spareparts roda dua dan roda empat, serta lampu otomotif dari FDR dan OSRAM.</p>
        </div>

        <form action="{{ route('products') }}" method="get" class="fdr-mega-search-form" role="search" style="max-width:520px;margin:0 auto 30px;">
            <label class="sr-only" for="fdr-mega-search">Cari produk otomotif</label>
            <input id="fdr-mega-search" type="search" name="q" value="{{ request('q') }}" placeholder="Cari ban atau lampu..." autocomplete="off">
            <button type="submit" aria-label="Cari produk"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>

        <div style="margin-bottom:24px;">
            <a class="fdr-mega-link" href="{{ route('products', ['browse' => 'all']) }}#product-list"><span>All Tire</span><i class="fa-solid fa-chevron-right"></i></a>
            <a class="fdr-mega-link" href="{{ route('products', ['browse' => 'inner']) }}#product-list"><span>Inner Tire</span><i class="fa-solid fa-chevron-right"></i></a>
            <a class="fdr-mega-link" href="{{ route('products', ['browse' => 'tubetype']) }}#product-list"><span>Tubetype Tire</span><i class="fa-solid fa-chevron-right"></i></a>
            <a class="fdr-mega-link" href="{{ route('products', ['browse' => 'tubeless']) }}#product-list"><span>Tubeless Tire</span><i class="fa-solid fa-chevron-right"></i></a>
        </div>

        <div id="product-list">
            <div class="fdr-mega-brand-grid" style="margin-top:30px;">
                <a class="fdr-brand-card fdr-brand-tire" href="{{ route('products', ['category' => 'fdr-tire']) }}#product-list">
                    <img src="{{ asset('uploads/general/fdr-tire-logo-white.webp') }}" alt="FDR Tire" loading="lazy">
                    <span>FDR TIRE</span><i class="fa-solid fa-arrow-right"></i>
                </a>
                <a class="fdr-brand-card fdr-brand-ultimate" href="{{ route('products', ['category' => 'fdr-ultimate']) }}#product-list">
                    <img src="{{ asset('uploads/general/fdr-tire-logo-white.webp') }}" alt="FDR Ultimate" loading="lazy">
                    <span>FDR ULTIMATE</span><i class="fa-solid fa-arrow-right"></i>
                </a>
                <a class="fdr-brand-card fdr-brand-champion" href="{{ route('products', ['category' => 'fdr-champion']) }}#product-list">
                    <img src="{{ asset('uploads/general/fdr-tire-logo-white.webp') }}" alt="FDR Champion" loading="lazy">
                    <span>FDR CHAMPION</span><i class="fa-solid fa-arrow-right"></i>
                </a>
                <a class="fdr-mega-link osram-mega-link osram-mega-logo-link" href="{{ route('products', ['category' => 'osram']) }}#product-list">
                    <span><img src="{{ asset('uploads/general/logo-osram.webp') }}" alt="OSRAM" loading="lazy"><small>Automotive Lighting</small></span><i class="fa-solid fa-chevron-right"></i>
                </a>
            </div>
        </div>

        <div class="text-center" style="margin-top:40px;">
            <a class="fdr-mega-view-all" href="{{ route('products', ['browse' => 'all']) }}#product-list">Lihat seluruh katalog <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
@endsection
