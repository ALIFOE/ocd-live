{{-- Logo officiel OCD Live. $variant : dark (« Live » noir, fonds clairs) | light (« Live » blanc, fonds sombres) --}}
<img class="ocd-logo" src="{{ asset(($variant ?? 'dark') === 'light' ? 'images/brand/logo-ocd-live-white.svg' : 'images/brand/logo-ocd-live.svg') }}" alt="{{ $ocd['brand'] }}" width="644" height="366">
