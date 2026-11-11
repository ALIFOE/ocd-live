<div class="sidemenu-wrapper d-none d-lg-block">
    <div class="sidemenu-content">
        <button class="closeButton sideMenuCls" aria-label="Fermer"><i class="far fa-times"></i></button>
        <div class="widget">
            <div class="vs-widget-about">
                <div class="footer-logo">
                    <a href="{{ route('home') }}">@include('partials.logo')</a>
                </div>
                <p class="footer-text">La chaîne de télé-achat africaine à la demande.</p>
                <div class="footer-social">
                    <a href="{{ $ocd['social']['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="{{ $ocd['social']['tiktok'] }}" target="_blank" rel="noopener" aria-label="TikTok">@include('partials.icon-tiktok')</a>
                    <a href="{{ $ocd['social']['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
        <div class="widget">
            <h3 class="widget_title">Réserver en 1 clic</h3>
            <a href="{{ route('booking.wizard', ['mode' => 'presentiel']) }}" class="vs-btn style2">Live au studio</a>
            <a href="{{ route('booking.wizard', ['mode' => 'distance']) }}" class="vs-btn">Live à distance</a>
        </div>
        <div class="widget">
            <h3 class="widget_title">Nous joindre</h3>
            <div class="wp-widget-contact">
                <p class="footer-info"><a href="tel:{{ preg_replace('/\s+/', '', $ocd['contact']['phone']) }}" data-event="cta_call"><i class="fas fa-phone-alt"></i>{{ $ocd['contact']['phone'] }}</a></p>
                <p class="footer-info"><a href="https://wa.me/{{ $ocd['contact']['whatsapp'] }}" target="_blank" rel="noopener" data-event="cta_whatsapp"><i class="fab fa-whatsapp"></i>WhatsApp</a></p>
                <p class="footer-info"><i class="fas fa-clock"></i>{{ $ocd['contact']['hours'] }}</p>
            </div>
        </div>
    </div>
</div>
