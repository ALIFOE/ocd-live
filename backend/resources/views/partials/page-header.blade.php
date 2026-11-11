{{-- Bandeau de titre (breadcumb du thème). $title, $crumb optionnel. --}}
<div class="breadcumb-wrapper" data-bg-src="{{ asset('assets/img/breadcumb/breadcumb-bg.jpg') }}">
    <div class="container z-index-common">
        <div class="breadcumb-content">
            <h1 class="breadcumb-title">{{ $title }}</h1>
            <div class="breadcumb-menu-wrap">
                <ul class="breadcumb-menu">
                    <li><a href="{{ route('home') }}">Accueil</a></li>
                    <li>{{ $crumb ?? $title }}</li>
                </ul>
            </div>
        </div>
    </div>
</div>
