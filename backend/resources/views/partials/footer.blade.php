@php($tel = preg_replace('/\s+/', '', $ocd['contact']['phone']))
<footer class="footer-wrapper footer-layout1" data-bg-src="{{ asset('assets/img/bg/bg-footer.jpg') }}">
    <div class="widget-area">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-md-6 col-lg-4 col-xl-4">
                    <div class="widget footer-widget">
                        <div class="vs-widget-about">
                            <div class="footer-logo">
                                <a href="{{ route('home') }}">@include('partials.logo', ['variant' => 'light'])</a>
                            </div>
                            <p class="footer-text">La chaîne de télé-achat africaine à la demande. Une initiative {{ $ocd['operator'] }}.</p>
                            <div class="footer-social">
                                <a href="{{ $ocd['social']['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                <a href="{{ $ocd['social']['tiktok'] }}" target="_blank" rel="noopener" aria-label="TikTok">@include('partials.icon-tiktok')</a>
                                <a href="{{ $ocd['social']['youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                                <a href="{{ $ocd['social']['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-2 col-xl-2">
                    <div class="widget widget_pages footer-widget">
                        <h3 class="widget_title">Explorer</h3>
                        <ul>
                            <li><a href="{{ route('concept') }}">Le concept</a></li>
                            <li><a href="{{ route('pricing') }}">Tarifs</a></li>
                            <li><a href="{{ route('faq') }}">FAQ</a></li>
                            <li><a href="{{ route('contact') }}">Contact</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-6 col-lg-2 col-xl-2">
                    <div class="widget widget_nav_menu footer-widget">
                        <h3 class="widget_title">Vendeurs</h3>
                        <div class="menu-all-pages-container footer-menu">
                            <ul class="menu">
                                <li><a href="{{ route('booking.wizard', ['mode' => 'presentiel']) }}">Live au studio</a></li>
                                <li><a href="{{ route('booking.wizard', ['mode' => 'distance']) }}">Live à distance</a></li>
                                <li><a href="{{ route('connection-test') }}">Test de connexion</a></li>
                                <li><a href="{{ auth()->check() ? route('account') : route('login') }}">Mon espace</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="widget footer-widget">
                        <h3 class="widget_title">Nous joindre</h3>
                        <div class="wp-widget-contact">
                            <p class="footer-address"><img src="{{ asset('assets/img/icon/earth-map.svg') }}" alt="">{{ $ocd['contact']['address'] }}</p>
                            <p class="footer-info"><a href="tel:{{ $tel }}" data-event="cta_call"><i class="fas fa-phone-alt"></i>{{ $ocd['contact']['phone'] }}</a></p>
                            <p class="footer-info"><i class="fas fa-clock"></i>{{ $ocd['contact']['hours'] }}</p>
                            <p class="footer-info"><a href="mailto:{{ $ocd['contact']['email'] }}"><i class="fas fa-envelope"></i>{{ $ocd['contact']['email'] }}</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="copyright-wrap">
            <p class="copyright-text">
                Copyright &copy; {{ date('Y') }} <a href="{{ route('home') }}">{{ $ocd['brand'] }}</a> · {{ $ocd['operator'] }}.
                <a href="{{ route('terms') }}">Conditions générales</a> · <a href="{{ route('privacy') }}">Confidentialité</a>
            </p>
        </div>
    </div>
</footer>
