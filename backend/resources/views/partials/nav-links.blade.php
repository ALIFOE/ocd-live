{{-- Liens du menu principal, partagés par le menu ordinateur et le menu mobile. --}}
<li><a href="{{ route('home') }}">Accueil</a></li>
<li><a href="{{ route('concept') }}">Le concept</a></li>
<li class="menu-item-has-children">
    <a href="{{ route('booking.wizard') }}">Réserver</a>
    <ul class="sub-menu">
        <li><a href="{{ route('booking.wizard', ['mode' => 'presentiel']) }}">Live en présentiel</a></li>
        <li><a href="{{ route('booking.wizard', ['mode' => 'distance']) }}">Live à distance</a></li>
        <li><a href="{{ route('connection-test') }}">Tester ma connexion</a></li>
        <li><a href="{{ auth()->check() ? route('account') : route('login') }}">Mon espace vendeur</a></li>
    </ul>
</li>
<li><a href="{{ route('pricing') }}">Tarifs</a></li>
<li><a href="{{ route('faq') }}">FAQ</a></li>
<li><a href="{{ route('contact') }}">Contact</a></li>
