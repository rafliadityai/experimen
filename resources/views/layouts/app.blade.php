<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta name="theme-color" content="#d90000">

    <title>@yield('title', 'PT Star Parts Motor | Distributor Produk Otomotif')</title>

    <meta name="description" content="@yield('description', 'PT Star Parts Motor sebagai partner distribusi produk otomotif berkualitas untuk kebutuhan bisnis dan kendaraan.')">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="author" content="PT Star Parts Motor">

    <link rel="canonical" href="{{ url()->current() }}">

    @section('opengraph')
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="PT Star Parts Motor">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="@yield('title', 'PT Star Parts Motor | Distributor Produk Otomotif')">
    <meta property="og:description" content="@yield('description', 'PT Star Parts Motor sebagai partner distribusi produk otomotif berkualitas untuk kebutuhan bisnis dan kendaraan.')">
    <meta property="og:url" content="{{ url()->current() }}">
    @yield('og_image')
    @show

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'PT Star Parts Motor | Distributor Produk Otomotif')">
    <meta name="twitter:description" content="@yield('description', 'PT Star Parts Motor sebagai partner distribusi produk otomotif berkualitas untuk kebutuhan bisnis dan kendaraan.')">
    @yield('twitter_image')

    <link rel="icon" href="{{ asset('uploads/general/star-parts-motor-favicon.webp') }}">
    <link rel="apple-touch-icon" href="{{ asset('uploads/general/star-parts-motor-favicon.webp') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" referrerpolicy="no-referrer">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">

    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}" media="all">

    @stack('styles')
</head>
<body class="@yield('body_class')">
    <a href="#main-content" class="skip-link">Langsung ke konten utama</a>

    <div class="site-wrapper">
        @include('partials.header')

        <main id="main-content">
            @yield('content')
        </main>

        @include('partials.footer')
    </div>

    <script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>

    @stack('scripts')
</body>
</html>
