{{-- Liens du menu principal, partagés par le menu ordinateur et le menu mobile. --}}
<li><a href="{{ route('home') }}">Accueil</a></li>
<li><a href="{{ route('concept') }}">Notre église</a></li>
<li><a href="{{ route('sermons') }}">Prédications</a></li>
<li class="menu-item-has-children">
    <a href="{{ route('pricing') }}">Événements</a>
    <ul class="sub-menu">
        <li><a href="{{ route('pricing') }}#evenements">Agenda à venir</a></li>
        <li><a href="{{ route('booking.wizard') }}">S’inscrire à un événement</a></li>
        <li><a href="{{ route('pricing') }}#formules">Formules d’inscription</a></li>
    </ul>
</li>
<li><a href="{{ route('giving') }}">Dons</a></li>
<li><a href="{{ route('faq') }}">FAQ</a></li>
<li><a href="{{ route('contact') }}">Contact</a></li>
