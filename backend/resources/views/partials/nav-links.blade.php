{{-- Liens du menu principal, partagés par le menu ordinateur et le menu mobile. --}}
<li><a href="{{ route('home') }}">Accueil</a></li>
<li class="menu-item-has-children">
    <a href="{{ route('churches') }}">Nos églises</a>
    <ul class="sub-menu">
        <li><a href="{{ route('churches') }}">Une famille, plusieurs adresses</a></li>
        <li><a href="{{ route('groupes') }}">Groupes de maison</a></li>
        <li><a href="{{ route('ministeres') }}">Nos ministères</a></li>
    </ul>
</li>
<li class="menu-item-has-children">
    <a href="{{ route('concept') }}">Qui sommes-nous ?</a>
    <ul class="sub-menu">
        <li><a href="{{ route('concept') }}">Notre identité &amp; notre vision</a></li>
        <li><a href="{{ route('concept') }}#equipe">Pasteur &amp; équipe</a></li>
        <li><a href="{{ route('formations') }}">Nos formations</a></li>
        <li><a href="{{ route('temoignages') }}">Témoignages</a></li>
        <li><a href="{{ route('faq') }}">Questions fréquentes</a></li>
    </ul>
</li>
<li><a href="{{ route('actualites.index') }}">Actualités</a></li>
<li class="menu-item-has-children">
    <a href="{{ route('medias') }}">Espace médias</a>
    <ul class="sub-menu">
        <li><a href="{{ route('sermons') }}">Prédications</a></li>
        <li><a href="{{ route('medias') }}">Direct &amp; plateformes</a></li>
        <li><a href="{{ route('pricing') }}">Événements</a></li>
        <li><a href="{{ route('booking.wizard') }}">S’inscrire à un événement</a></li>
    </ul>
</li>
<li><a href="{{ route('servir') }}">Servir</a></li>
<li><a href="{{ route('signalement') }}">C.S.A.</a></li>
<li><a href="{{ route('giving') }}">Faire un don</a></li>
