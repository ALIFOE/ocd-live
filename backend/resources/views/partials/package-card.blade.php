{{-- Carte formule d'inscription (package-style1 du thème). $package : App\Models\Package ; $mode : presentiel|distance ; $index : position --}}
<div class="package-style1 ocd-pack {{ $package->is_featured ? 'active' : '' }}">
    @if ($package->is_featured)
        <span class="ocd-tag">Recommandée</span>
    @endif
    <h3 class="package-title">{{ $package->name }}</h3>
    <div class="package-body">
        <div class="package-icon"><img src="{{ asset('assets/img/icon/pack-i-1-'.(($index ?? 0) % 3 + 1).'.png') }}" alt=""></div>
        <div class="package-price">{{ number_format($package->price, 0, ',', ' ') }}<span class="duration"> FCFA</span></div>
    </div>
    <div class="package-label">
        {{ $package->tagline }}
    </div>
    <div class="package-list">
        <ul>
            @foreach (array_slice($package->features ?? [], 0, 4) as $feature)
                <li><i class="far fa-check"></i><span class="availabel">{{ $feature }}</span></li>
            @endforeach
        </ul>
    </div>
    <a href="{{ route('booking.wizard', ['mode' => $mode, 'formule' => $package->slug]) }}" class="package-btn vs-btn style7">S’inscrire</a>
</div>
