<!doctype html>
<html class="no-js" lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title')@yield('title') · @endif{{ $eglise['nom'] }} — {{ $eglise['convention'] }}</title>
    <meta name="description" content="@yield('description', $eglise['nom'].' — '.$eglise['convention'].', '.$eglise['association'].'. Horaires des cultes, prédications, événements et contact à Lomé, Togo.')">
    <meta name="theme-color" content="#051821">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $eglise['nom'] }}">
    <meta property="og:title" content="@yield('title', $eglise['nom'].' — '.$eglise['convention'])">
    <meta property="og:description" content="@yield('description', $eglise['slogan'].'. Une maison de paix, une famille en Christ à Lomé, Togo.')">
    <meta property="og:image" content="{{ asset('assets/img/hero/hero-3-1.jpg') }}">

    <link rel="icon" href="{{ asset('images/brand/favicon.svg') }}" type="image/svg+xml">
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

    @include('partials.actualite-alert')
    @include('partials.mobile-menu')
    @include('partials.sidemenu')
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
    <a href="https://wa.me/{{ $eglise['contact']['whatsapp'] }}?text={{ rawurlencode('Bonjour, j’ai une question à propos de l’Église Baptiste SHALOM.') }}"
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
