<div class="sidemenu-wrapper d-none d-lg-block">
    <div class="sidemenu-content">
        <button class="closeButton sideMenuCls" aria-label="Fermer"><i class="far fa-times"></i></button>
        <div class="widget">
            <div class="vs-widget-about">
                <div class="footer-logo">
                    <a href="{{ route('home') }}">@include('partials.logo')</a>
                </div>
                <p class="footer-text">{{ $eglise['signature'] }} — {{ $eglise['convention'] }}, {{ $eglise['association'] }}.</p>
                <div class="footer-social">
                    <a href="{{ $eglise['contact']['reseaux']['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="{{ $eglise['contact']['reseaux']['youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="{{ $eglise['contact']['reseaux']['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
        <div class="widget">
            <h3 class="widget_title">Venir aux cultes</h3>
            <a href="{{ route('concept') }}#horaires" class="vs-btn style2">Horaires des cultes</a>
            <a href="{{ route('booking.wizard') }}" class="vs-btn">S’inscrire à un événement</a>
        </div>
        <div class="widget">
            <h3 class="widget_title">Nous joindre</h3>
            <div class="wp-widget-contact">
                <p class="footer-info"><a href="tel:{{ preg_replace('/\s+/', '', $eglise['contact']['telephone']) }}" data-event="cta_call"><i class="fas fa-phone-alt"></i>{{ $eglise['contact']['telephone'] }}</a></p>
                <p class="footer-info"><a href="https://wa.me/{{ $eglise['contact']['whatsapp'] }}" target="_blank" rel="noopener" data-event="cta_whatsapp"><i class="fab fa-whatsapp"></i>WhatsApp</a></p>
                <p class="footer-info"><i class="fas fa-clock"></i>{{ $eglise['contact']['horaires_secretariat'] }}</p>
            </div>
        </div>
    </div>
</div>
