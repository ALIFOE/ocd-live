@php($tel = preg_replace('/\s+/', '', $eglise['contact']['telephone']))
<footer class="footer-wrapper footer-layout1" data-bg-src="{{ asset('assets/img/bg/bg-footer.jpg') }}">
    <div class="widget-area">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-md-6 col-lg-3">
                    <div class="widget footer-widget">
                        <div class="vs-widget-about">
                            <div class="footer-logo">
                                <a href="{{ route('home') }}">@include('partials.logo', ['variant' => 'light'])</a>
                            </div>
                            <p class="footer-text">{{ $eglise['signature'] }}. Membre de la {{ $eglise['convention'] }}, sous la couverture de l’{{ $eglise['association'] }}.</p>
                            <div class="footer-social">
                                <a href="{{ $eglise['contact']['reseaux']['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                <a href="{{ $eglise['contact']['reseaux']['youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                                <a href="{{ $eglise['contact']['reseaux']['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <div class="widget widget_pages footer-widget">
                        <h3 class="widget_title">Découvrir</h3>
                        <ul>
                            <li><a href="{{ route('concept') }}">Qui sommes-nous ?</a></li>
                            <li><a href="{{ route('ministeres') }}">Nos ministères</a></li>
                            <li><a href="{{ route('groupes') }}">Groupes de maison</a></li>
                            <li><a href="{{ route('formations') }}">Formations</a></li>
                            <li><a href="{{ route('churches') }}">Nos églises</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <div class="widget widget_nav_menu footer-widget">
                        <h3 class="widget_title">Vie d’église</h3>
                        <div class="menu-all-pages-container footer-menu">
                            <ul class="menu">
                                <li><a href="{{ route('actualites.index') }}">Actualités</a></li>
                                <li><a href="{{ route('sermons') }}">Prédications</a></li>
                                <li><a href="{{ route('medias') }}">Espace médias</a></li>
                                <li><a href="{{ route('pricing') }}">Événements</a></li>
                                <li><a href="{{ route('servir') }}">Servir</a></li>
                                <li><a href="{{ route('signalement') }}">C.S.A.</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <div class="widget widget_nav_menu footer-widget">
                        <h3 class="widget_title">Pratique</h3>
                        <div class="menu-all-pages-container footer-menu">
                            <ul class="menu">
                                <li><a href="{{ route('concept') }}#horaires">Horaires des cultes</a></li>
                                <li><a href="{{ route('booking.wizard') }}">S’inscrire à un événement</a></li>
                                <li><a href="{{ route('giving') }}">Faire un don</a></li>
                                <li><a href="{{ route('faq') }}">Questions fréquentes</a></li>
                                <li><a href="{{ auth()->check() ? route('account') : route('login') }}">Mon espace</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="widget footer-widget">
                        <h3 class="widget_title">Nous joindre</h3>
                        <div class="wp-widget-contact">
                            <p class="footer-address"><img src="{{ asset('assets/img/icon/earth-map.svg') }}" alt="">{{ $eglise['contact']['adresse_complete'] }}</p>
                            <p class="footer-info"><a href="tel:{{ $tel }}" data-event="cta_call"><i class="fas fa-phone-alt"></i>{{ $eglise['contact']['telephone'] }}</a></p>
                            <p class="footer-info"><i class="fas fa-clock"></i>{{ $eglise['contact']['horaires_secretariat'] }}</p>
                            <p class="footer-info"><a href="mailto:{{ $eglise['contact']['email'] }}"><i class="fas fa-envelope"></i>{{ $eglise['contact']['email'] }}</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="copyright-wrap">
            <p class="copyright-text">
                Copyright &copy; {{ date('Y') }} <a href="{{ route('home') }}">{{ $eglise['nom'] }}</a> — {{ $eglise['association'] }}.
                <a href="{{ route('terms') }}">Conditions générales</a> · <a href="{{ route('privacy') }}">Confidentialité</a>
            </p>
        </div>
    </div>
</footer>
