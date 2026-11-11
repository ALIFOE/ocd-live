@php($tel = preg_replace('/\s+/', '', $ocd['contact']['phone']))
<header class="vs-header header-layout1">
    <div class="header-top">
        <div class="container-xxl">
            <div class="row justify-content-between align-items-center gx-50">
                <div class="col">
                    <div class="header-info">
                        <ul>
                            <li><i class="fas fa-clock"></i>{{ $ocd['contact']['hours'] }}</li>
                            <li><i class="fas fa-phone-alt"></i><a href="tel:{{ $tel }}" data-event="cta_call">{{ $ocd['contact']['phone'] }}</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-auto d-none d-lg-block">
                    <div class="header-links">
                        <ul>
                            <li><a href="{{ route('connection-test') }}">Tester ma connexion</a></li>
                            <li><a href="{{ route('faq') }}">Aide</a></li>
                            <li>
                                @auth
                                    <a href="{{ route('account') }}">Mon espace</a>
                                @else
                                    <a href="{{ route('login') }}">Connexion vendeur</a>
                                @endauth
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-auto d-none d-md-block">
                    <div class="header-social">
                        <ul>
                            <li><a href="{{ $ocd['social']['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="{{ $ocd['social']['tiktok'] }}" target="_blank" rel="noopener" aria-label="TikTok">@include('partials.icon-tiktok')</a></li>
                            <li><a href="{{ $ocd['social']['youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a></li>
                            <li><a href="{{ $ocd['social']['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a></li>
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
                            <a href="{{ route('home') }}">@include('partials.logo')</a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <nav class="main-menu menu-style1 d-none d-lg-block" aria-label="Menu principal">
                            <ul>@include('partials.nav-links')</ul>
                        </nav>
                    </div>
                    <div class="col-auto d-flex align-items-center">
                        <div class="header-btn">
                            <a href="tel:{{ $tel }}" class="icon-btn d-none d-sm-inline-block" data-event="cta_call" aria-label="Appeler OCD Live"><i class="fas fa-phone-alt"></i></a>
                            <a href="{{ route('booking.wizard') }}" class="vs-btn style2 d-none d-lg-inline-block" data-ocd-choice>Réserver mon live</a>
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
