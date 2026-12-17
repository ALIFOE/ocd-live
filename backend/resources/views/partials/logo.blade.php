{{-- Logo de l'Église Baptiste SHALOM. $variant : dark (fonds clairs) | light (fonds sombres) --}}
<img class="ocd-logo" src="{{ asset(($variant ?? 'dark') === 'light' ? 'images/brand/logo-shalom-white.svg' : 'images/brand/logo-shalom.svg') }}" alt="{{ $eglise['nom'] }} — {{ $eglise['convention'] }}" width="620" height="150">
