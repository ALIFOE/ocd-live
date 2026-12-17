@extends('layouts.site')

@section('title', 'Mon espace')
@section('hide_cta', true)

@section('content')
    @include('partials.page-header', ['title' => 'Bonjour '.$user->name, 'crumb' => 'Mon espace'])

    <div class="vs-checkout-wrapper space">
        <div class="container">
            <div class="d-flex flex-wrap gap-3 mb-5">
                <a href="{{ route('booking.wizard', ['mode' => 'distance']) }}" class="vs-btn style2"><i class="fas fa-laptop me-1"></i> Participation en ligne</a>
                <a href="{{ route('booking.wizard', ['mode' => 'presentiel']) }}" class="vs-btn style2"><i class="fas fa-church me-1"></i> Participation sur place</a>
                <a href="{{ route('connection-test') }}" class="vs-btn"><i class="fas fa-wifi me-1"></i> Tester ma connexion</a>
            </div>

            <div class="row gx-60">
                <div class="col-lg-8 mb-5 mb-lg-0">
                    <h2 class="h4">Mes inscriptions</h2>
                    @if ($bookings->isEmpty())
                        <div class="ocd-box text-center">
                            <p>Vous n’avez pas encore d’inscription.</p>
                            <a href="{{ route('booking.wizard') }}" class="vs-btn style2">M’inscrire à un événement</a>
                        </div>
                    @else
                        <table class="cart_table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Formule</th>
                                    <th>Statut</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bookings as $booking)
                                    <tr class="cart_item">
                                        <td data-title="Date">
                                            <strong class="product-quantity">{{ $booking->localStart()->translatedFormat('d M') }} · {{ $booking->localStart()->format('H\hi') }}</strong>
                                        </td>
                                        <td data-title="Formule">{{ $booking->package->name }}<br><small>{{ $booking->reference }} · {{ $booking->modeLabel() }}</small></td>
                                        <td data-title="Statut"><span class="ocd-status {{ $booking->status->badgeClass() }}">{{ $booking->status->getLabel() }}</span></td>
                                        <td><a href="{{ route('bookings.show', $booking->reference) }}" class="vs-btn style6">Voir</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>

                <div class="col-lg-4">
                    <div class="ocd-box mb-4">
                        <h3 class="h4 mb-2">Crédits d’inscription</h3>
                        @forelse ($credits as $credit)
                            <ul class="ocd-sum mb-3">
                                <li><span>{{ $credit->package->name }}</span><strong>{{ $credit->remaining() }} restant{{ $credit->remaining() > 1 ? 's' : '' }}</strong></li>
                            </ul>
                            @if ($credit->expires_at)
                                <p class="ocd-note mt-0">Jusqu’au {{ $credit->expires_at->translatedFormat('j F Y') }}</p>
                            @endif
                            <a href="{{ route('booking.wizard', ['credit' => $credit->id]) }}" class="vs-btn style2 mb-3">Utiliser</a>
                        @empty
                            <p>Aucun crédit d’inscription disponible.</p>
                            <a href="{{ route('pricing') }}" class="vs-btn">Voir les formules</a>
                        @endforelse
                    </div>

                    <div class="ocd-box">
                        <h3 class="h4 mb-2"><i class="fas fa-church me-1"></i> {{ $business?->name ?? 'Mon église locale / groupe' }}</h3>
                        @if ($business)
                            <ul class="ocd-sum">
                                <li><span>Ministère / fonction</span><strong>{{ $business->activity }}</strong></li>
                                <li><span>Ville / adresse</span><strong>{{ $business->address }} {{ $business->city }}</strong></li>
                                <li><span>Pays</span><strong>{{ $business->countryName() }}</strong></li>
                                <li><span>Téléphone</span><strong>{{ $business->public_phone }}</strong></li>
                            </ul>
                        @else
                            <p>Renseigné à votre première inscription.</p>
                        @endif
                        <p class="ocd-note">{{ $user->email }}</p>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="ocd-link"><i class="fas fa-sign-out-alt me-1"></i> Me déconnecter</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
