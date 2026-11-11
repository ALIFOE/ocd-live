{{-- Mise en page de la connexion régie : même squelette que layouts.site (gabarit Audicast), avec Livewire pour le formulaire Filament. --}}
<!doctype html>
<html class="no-js" lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#051821">
    <title>Connexion régie · {{ $ocd['brand'] }}</title>

    <link rel="icon" href="{{ asset('images/brand/favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/apple-touch-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ocdlive.css') }}?v={{ filemtime(public_path('css/ocdlive.css')) }}">
</head>
<body data-api="{{ url('/api/v1') }}">

    @include('partials.mobile-menu')
    @include('partials.sidemenu')
    @include('partials.choice')
    @include('partials.header')

    <main id="contenu">
        @include('partials.page-header', ['title' => 'Régie '.$ocd['brand'], 'crumb' => 'Connexion régie'])

        {{ $slot }}
    </main>

    @include('partials.footer')

    <a href="#" class="scrollToTop scroll-btn" aria-label="Haut de page"><i class="far fa-arrow-up"></i></a>

    <script src="{{ asset('assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/app.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}"></script>
    @filamentScripts(withCore: true)
</body>
</html>
