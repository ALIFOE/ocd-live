<div class="vs-menu-wrapper">
    <div class="vs-menu-area text-center">
        <button class="vs-menu-toggle" aria-label="Fermer le menu"><i class="fal fa-times"></i></button>
        <div class="mobile-logo">
            <a href="{{ route('home') }}">@include('partials.logo')</a>
        </div>
        <div class="vs-mobile-menu">
            <ul>@include('partials.nav-links')</ul>
        </div>
        <div class="px-4 pb-4">
            <a href="{{ route('giving') }}" class="vs-btn style2 w-100">Faire un don</a>
        </div>
    </div>
</div>
