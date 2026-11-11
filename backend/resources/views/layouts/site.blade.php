<!doctype html>
<html class="no-js" lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title')@yield('title') · @endif{{ $ocd['brand'] }} — Télé-achat en direct</title>
    <meta name="description" content="@yield('description', 'Réservez votre live de 1 h 30 au studio OCD Live à Lomé ou à distance, et vendez vos produits en direct sur House of Challenge.')">
    <meta name="theme-color" content="#051821">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $ocd['brand'] }}">
    <meta property="og:title" content="@yield('title', $ocd['brand'].' — Télé-achat en direct')">
    <meta property="og:description" content="@yield('description', 'Le marketing avant la vente : présentez vos produits en direct à toute l’Afrique.')">
    <meta property="og:image" content="{{ asset('assets/img/hero/hero-3-1.jpg') }}">

    <link rel="icon" href="{{ asset('images/brand/favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ocdlive.css') }}?v={{ filemtime(public_path('css/ocdlive.css')) }}">
    @stack('head')
</head>
<body class="@yield('body_class')" data-api="{{ url('/api/v1') }}" data-sw="{{ asset('sw.js') }}">

    @stack('intro')

    @include('partials.mobile-menu')
    @include('partials.sidemenu')
    @include('partials.choice')
    @include('partials.header')

    <main id="contenu">
        @if (session('status'))
            <div class="container">
                <div class="alert alert-success ocd-flash" role="status"><i class="fas fa-check-circle me-2"></i>{{ session('status') }}</div>
            </div>
        @endif

        @yield('content')

        @unless (View::hasSection('hide_cta'))
            @include('partials.cta-question')
        @endunless
    </main>

    @include('partials.footer')

    <a href="#" class="scrollToTop scroll-btn" aria-label="Haut de page"><i class="far fa-arrow-up"></i></a>
    <a href="https://wa.me/{{ $ocd['contact']['whatsapp'] }}?text={{ rawurlencode('Bonjour OCD Live, j’ai une question sur les lives.') }}"
       class="ocd-wa" target="_blank" rel="noopener" data-event="cta_whatsapp" aria-label="Nous écrire sur WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script src="{{ asset('assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/app.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}"></script>
    @stack('scripts')
</body>
</html>
