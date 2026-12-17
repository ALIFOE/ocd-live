@extends('layouts.site')

@section('title', 'Inscription à un événement')
@section('description', 'Inscrivez-vous en une page à un événement de l’Église Baptiste SHALOM : participation sur place ou en ligne, date, heure, formule et vos coordonnées. Place bloquée pendant le paiement Mobile Money.')
@section('hide_cta', true)

@php
    $user = auth()->user();
    $bootstrap = [
        'api' => url('/api/v1'),
        'preset' => $preset,
        'packages' => $packages,
        'credits' => $credits,
        'countries' => $ocd['countries'],
        'user' => $user ? ['name' => $user->name, 'email' => $user->email, 'phone' => $user->phone] : null,
    ];
@endphp

@section('content')
    @include('partials.page-header', ['title' => 'Inscription à un événement', 'crumb' => 'Inscription'])

    <script type="application/json" id="booking-data">{!! Js::encode($bootstrap) !!}</script>

    <div class="vs-checkout-wrapper space-top space-extra-bottom">
        <div class="container">
            <form id="booking-form" class="woocommerce-checkout ocd-form" novalidate>
                <div class="alert alert-danger" id="form-error" role="alert" hidden></div>

                <div class="row gx-60">
                    <div class="col-lg-6">
                        <h2 class="h4">Votre participation</h2>
                        <div class="row">
                            <div class="col-12 form-group">
                                <select class="form-select" id="f-mode" data-field="mode" required aria-label="Mode de participation">
                                    <option value="" disabled @selected(! $preset['mode'])>Mode de participation *</option>
                                    <option value="presentiel" @selected($preset['mode'] === 'presentiel')>Sur place (au temple)</option>
                                    <option value="distance" @selected($preset['mode'] === 'distance')>En ligne (visioconférence)</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <select class="form-select" id="f-date" required aria-label="Date de l’événement">
                                    <option value="">Chargement des dates…</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <select class="form-select" id="f-time" data-field="starts_at" required disabled aria-label="Heure">
                                    <option value="">Heure *</option>
                                </select>
                            </div>
                            <div class="col-12 form-group">
                                <select class="form-select" id="f-offer" data-field="package" required aria-label="Formule d’inscription"></select>
                            </div>
                            <div class="col-12 form-group">
                                <textarea class="form-control" id="f-products" data-field="products" required minlength="3" maxlength="2000" placeholder="Précisions utiles * (nombre de participants, repas, besoins particuliers…)" aria-label="Précisions"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <h2 class="h4">Vos coordonnées</h2>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <input class="form-control" id="f-name" data-field="contact.name" required autocomplete="name" maxlength="120" placeholder="Nom complet *" aria-label="Nom complet">
                            </div>
                            <div class="col-md-6 form-group">
                                <input class="form-control" id="f-phone" data-field="contact.phone" type="tel" required autocomplete="tel" inputmode="tel" placeholder="Téléphone / WhatsApp *" aria-label="Téléphone">
                            </div>
                            <div class="col-md-6 form-group">
                                <input class="form-control" id="f-email" data-field="contact.email" type="email" required autocomplete="email" inputmode="email" maxlength="190" placeholder="E-mail *" aria-label="E-mail">
                            </div>
                            <div class="col-md-6 form-group">
                                <select class="form-select" id="f-country" data-field="country" required aria-label="Pays">
                                    @foreach ($ocd['countries'] as $code => $name)
                                        <option value="{{ $code }}" @selected(($business?->country ?? 'TG') === $code)>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <input class="form-control" id="f-business" data-field="business.name" required maxlength="150" value="{{ $business?->name }}" placeholder="Église locale / groupe *" aria-label="Église locale ou groupe">
                            </div>
                            <div class="col-md-6 form-group">
                                <input class="form-control" id="f-activity" data-field="business.activity" required maxlength="150" value="{{ $business?->activity }}" placeholder="Ministère / fonction *" aria-label="Ministère ou fonction">
                            </div>
                            <div class="col-12 form-group">
                                <input class="form-control" id="f-address" data-field="business.address" required maxlength="255" value="{{ $business?->address }}" placeholder="Ville / adresse *" aria-label="Ville et adresse">
                            </div>
                        </div>
                    </div>
                </div>

                <h4 class="mt-4 pt-lg-2">Votre inscription</h4>
                <table class="cart_table mb-20">
                    <thead>
                        <tr>
                            <th>Participation</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Formule</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="cart_item">
                            <td data-title="Participation"><strong class="product-quantity" id="sum-mode">—</strong></td>
                            <td data-title="Date" id="sum-date">—</td>
                            <td data-title="Heure" id="sum-time">—</td>
                            <td data-title="Formule" id="sum-package">—</td>
                        </tr>
                    </tbody>
                    <tfoot class="checkout-ordertable">
                        <tr class="order-total">
                            <th>Total</th>
                            <td data-title="Total" colspan="3"><strong><span class="amount" id="sum-total">—</span></strong></td>
                        </tr>
                    </tfoot>
                </table>

                <div class="woocommerce-checkout-payment">
                    <div class="custom-checkbox">
                        <input type="checkbox" id="f-accept" data-field="accept_terms" required>
                        <label for="f-accept">J’accepte les <a href="{{ route('terms') }}" target="_blank">conditions générales</a> et, le cas échéant, la diffusion de mon image pendant l’événement.</label>
                    </div>
                    <div class="form-row place-order">
                        <button type="submit" class="vs-btn style2" id="btn-submit"><i class="fas fa-lock me-1"></i> Valider mon inscription</button>
                    </div>
                    <p class="ocd-note" id="hold-note"><i class="fas fa-clock me-1"></i> Votre place est gardée <strong>{{ $ocd['hold_minutes'] }} minutes</strong> le temps de régler par T-Money ou Flooz.</p>
                    @guest
                        <p class="ocd-note mb-0">Déjà inscrit ? <a href="{{ route('login') }}">Connectez-vous</a> pour retrouver vos inscriptions.</p>
                    @endguest
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/booking.js') }}?v={{ filemtime(public_path('js/booking.js')) }}"></script>
@endpush
