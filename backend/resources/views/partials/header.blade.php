@php($tel = preg_replace('/\s+/', '', $eglise['contact']['telephone']))
<header class="vs-header header-layout1">
    <div class="header-top">
        <div class="container-xxl">
            <div class="row justify-content-between align-items-center gx-50">
                <div class="col">
                    <div class="header-info">
                        <ul>
                            <li><i class="fas fa-clock"></i>{{ $eglise['cultes'][0]['jour'] }} · {{ $eglise['cultes'][0]['heure'] }}</li>
                            <li><i class="fas fa-phone-alt"></i><a href="tel:{{ $tel }}" data-event="cta_call">{{ $eglise['contact']['telephone'] }}</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-auto d-none d-lg-block">
                    <div class="header-links">
                        <ul>
                            <li><a href="{{ route('actualites.index') }}">Actualités</a></li>
                            <li><a href="{{ route('contact') }}">Contact</a></li>
                            <li>
                                @auth
                                    <a href="{{ route('account') }}">Mon espace</a>
                                @else
                                    <a href="{{ route('login') }}">Mon espace membre</a>
                                @endauth
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-auto d-none d-md-block">
                    <div class="header-social">
                        <ul>
                            <li><a href="{{ $eglise['contact']['reseaux']['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="{{ $eglise['contact']['reseaux']['youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a></li>
                            <li><a href="{{ $eglise['contact']['reseaux']['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="sticky-wrap">
        <div class="sticky-active">
            <div class="container-xxl">
                <div class="row justify-content-between align-items-center">
                    <div class="col-auto">
                        <div class="header-logo">
                            <a href="{{ route('home') }}" aria-label="{{ $eglise['nom'] }} — Accueil">@include('partials.logo')</a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <nav class="main-menu menu-style1 d-none d-lg-block" aria-label="Menu principal">
                            <ul>@include('partials.nav-links')</ul>
                        </nav>
                    </div>
                    <div class="col-auto d-flex align-items-center">
                        <div class="header-btn">
                            <a href="tel:{{ $tel }}" class="icon-btn d-none d-sm-inline-block" data-event="cta_call" aria-label="Appeler l’église"><i class="fas fa-phone-alt"></i></a>
                            <a href="{{ route('giving') }}" class="vs-btn style2 d-none d-lg-inline-block">Faire un don</a>
                            <button class="bar-btn sideMenuToggler d-none d-lg-inline-block" aria-label="Ouvrir le panneau">
                                <span class="bar"></span> <span class="bar"></span> <span class="bar"></span>
                            </button>
                        </div>
                        <button class="vs-menu-toggle d-inline-block d-lg-none" aria-label="Ouvrir le menu"><i class="fal fa-bars"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
