@extends('layouts.site')

@php
    use App\Enums\BookingMode;
    use App\Enums\BookingStatus;

    $status = $booking->status;
    $payment = $booking->payment;
    $isPending = $status === BookingStatus::PendingPayment;
    $holdActive = $booking->holdIsActive();
    $canPay = $booking->needsPayment() || ($status === BookingStatus::Expired && $payment && $payment->status->value !== 'paid');
    $waText = rawurlencode('Bonjour Église Baptiste SHALOM, je vous écris pour mon inscription '.$booking->reference.'.');
    $holdSeconds = $booking->holdSecondsLeft();
@endphp

@section('title', 'Inscription '.$booking->reference)
@section('hide_cta', true)

@push('head')
    <meta name="robots" content="noindex, nofollow">
@endpush

@section('content')
    @include('partials.page-header', ['title' => 'Inscription '.$booking->reference, 'crumb' => 'Suivi'])

    <div class="vs-checkout-wrapper space-top space-extra-bottom ocd-booking-status"
         data-status="{{ $status->value }}"
         data-key="{{ $key }}"
         data-api="{{ url('/api/v1/bookings/'.$booking->reference) }}"
         data-hold-seconds="{{ $holdSeconds }}">
        <div class="container">

            @if ($errors->any())
                <div class="alert alert-danger mb-4"><i class="fas fa-exclamation-triangle me-2"></i>{{ $errors->first() }}</div>
            @endif

            <div class="nav tabnav-style1 ocd-steps" aria-label="Avancement">
                @foreach ($steps as $i => $step)
                    <span class="nav-link {{ $step['done'] ? 'is-done' : '' }} {{ $step['current'] ? 'active' : '' }}"><span class="n">{{ $i + 1 }}.</span> <span class="t">{{ $step['label'] }}</span></span>
                @endforeach
            </div>

            <div class="row gx-60">
                <div class="col-lg-8 mb-5 mb-lg-0">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                        <div>
                            <span class="ocd-status {{ $status->badgeClass() }}">{{ $status->getLabel() }}</span>
                            <h2 class="h3 mt-3 mb-1">{{ $booking->scheduleLabel() }}</h2>
                            <p class="mb-0">{{ $booking->modeLabel() }} · heure de Lomé (GMT)</p>
                        </div>
                        @if (in_array($status, [BookingStatus::Confirmed, BookingStatus::Ready, BookingStatus::ToValidate], true))
                            <a href="{{ route('api.v1.bookings.calendar', ['reference' => $booking->reference, 'cle' => $booking->access_key]) }}" class="vs-btn">
                                <i class="far fa-calendar-plus me-1"></i> Ajouter à mon agenda
                            </a>
                        @endif
                    </div>

                    @if ($isPending && $holdActive)
                        <div class="ocd-hold" id="hold-countdown">
                            <h3 class="h5 mb-3"><i class="fas fa-lock me-1"></i> Place bloquée pour vous encore :</h3>
                            <div class="countdown-style1">
                                <div class="countdown-area">
                                    <div class="countdown-item"><p class="countdown-number" id="hold-min">{{ intdiv($holdSeconds, 60) }}</p><span class="countdown-label">min</span></div>
                                    <div class="countdown-item"><p class="countdown-number" id="hold-sec">{{ str_pad((string) ($holdSeconds % 60), 2, '0', STR_PAD_LEFT) }}</p><span class="countdown-label">sec</span></div>
                                </div>
                            </div>
                        </div>
                    @elseif ($status === BookingStatus::Expired && $payment?->status->value === 'paid')
                        <div class="media-style3 ocd-state">
                            <div class="media-icon"><i class="fas fa-redo"></i></div>
                            <div class="media-body">
                                <h4 class="media-title h5">Paiement reçu : choisissez une autre date</h4>
                                <p class="media-text">Votre crédit d’inscription est disponible. <a href="{{ route('login') }}">Connectez-vous</a> pour vous inscrire sans repayer.</p>
                            </div>
                        </div>
                    @elseif ($isPending || $status === BookingStatus::Expired)
                        <div class="alert alert-warning">
                            <i class="fas fa-hourglass-end me-2"></i>
                            Délai de {{ $ocd['hold_minutes'] }} minutes dépassé. <strong>Déjà payé ?</strong> Saisissez quand même la référence ci-dessous.
                            Sinon, <a href="{{ route('booking.wizard') }}">choisissez une autre date</a>.
                        </div>
                    @endif

                    @switch($status)
                        @case(BookingStatus::PaymentSubmitted)
                            <div class="media-style3 ocd-state">
                                <div class="media-icon"><i class="fas fa-search-dollar"></i></div>
                                <div class="media-body">
                                    <h4 class="media-title h5">Paiement en cours de vérification</h4>
                                    <p class="media-text">Transaction <strong>{{ $payment?->payer_reference }}</strong> ({{ $payment?->methodLabel() }}). Vous recevrez un e-mail et un WhatsApp. Cette page se met à jour toute seule.</p>
                                </div>
                            </div>
                            @break
                        @case(BookingStatus::ToValidate)
                            <div class="media-style3 ocd-state">
                                <div class="media-icon"><i class="fas fa-clipboard-check"></i></div>
                                <div class="media-body">
                                    <h4 class="media-title h5">Paiement confirmé, validation en cours</h4>
                                    <p class="media-text">L’équipe vérifie vos précisions puis confirme votre inscription.</p>
                                </div>
                            </div>
                            @break
                        @case(BookingStatus::Confirmed)
                        @case(BookingStatus::Ready)
                            <div class="media-style3 ocd-state is-success">
                                <div class="media-icon"><i class="fas fa-check-circle"></i></div>
                                <div class="media-body">
                                    <h4 class="media-title h5">Votre inscription est confirmée</h4>
                                    <p class="media-text">Rappels 3 jours, 1 jour et 2 heures avant l’événement.</p>
                                </div>
                            </div>
                            <div class="ocd-checklist">
                                <h3 class="h5">Votre checklist</h3>
                                <div class="list-style2">
                                    <ul class="list-unstyled">
                                        <li>Votre formule et le détail de votre participation</li>
                                        <li>Le lieu et l’heure indiqués ci-dessus</li>
                                        <li>Votre téléphone / WhatsApp pour être joint</li>
                                        @if ($booking->mode === BookingMode::Presentiel)
                                            <li>Arrivée 20 min avant : {{ $ocd['contact']['address'] }}</li>
                                        @else
                                            <li>Le lien de connexion vous sera envoyé avant l’événement</li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                            @if ($booking->mode === BookingMode::Distance)
                                <div class="alert {{ $booking->connection_tested_at ? 'alert-success' : 'alert-warning' }} d-flex flex-wrap align-items-center justify-content-between gap-3">
                                    <span>
                                        <i class="fas fa-wifi me-2"></i>
                                        @if ($booking->connection_tested_at)
                                            Test de connexion réussi le {{ $booking->connection_tested_at->setTimezone($ocd['studio_timezone'])->translatedFormat('j F à H\hi') }}.
                                        @else
                                            <strong>Test de connexion conseillé</strong> (1 minute).
                                        @endif
                                    </span>
                                    <a href="{{ $booking->connectionTestUrl() }}" class="vs-btn style2">Faire le test</a>
                                </div>
                            @endif
                            @break
                        @case(BookingStatus::Live)
                            <div class="media-style3 ocd-state is-live">
                                <div class="media-icon"><i class="fas fa-circle"></i></div>
                                <div class="media-body"><h4 class="media-title h5">L’événement est en cours !</h4><p class="media-text">Bonne participation.</p></div>
                            </div>
                            @break
                        @case(BookingStatus::Completed)
                            <div class="media-style3 ocd-state">
                                <div class="media-icon"><i class="fas fa-flag-checkered"></i></div>
                                <div class="media-body"><h4 class="media-title h5">Événement terminé</h4><p class="media-text">Merci d’avoir participé ! Inscrivez-vous au prochain événement.</p></div>
                            </div>
                            <a href="{{ route('booking.wizard', ['mode' => $booking->mode->value]) }}" class="vs-btn style2">M’inscrire à un autre événement</a>
                            @break
                        @case(BookingStatus::Refused)
                        @case(BookingStatus::Cancelled)
                            <div class="media-style3 ocd-state">
                                <div class="media-icon"><i class="fas fa-ban"></i></div>
                                <div class="media-body">
                                    <h4 class="media-title h5">{{ $status === BookingStatus::Refused ? 'Inscription non retenue' : 'Inscription annulée' }}</h4>
                                    <p class="media-text">
                                        {{ $booking->refusal_reason ?? $booking->cancellation_reason ?? 'Contactez-nous pour en savoir plus.' }}
                                        @if ($booking->credit_id)
                                            Le crédit d’inscription est recrédité : <a href="{{ route('login') }}">connectez-vous</a> pour choisir une autre date.
                                        @endif
                                    </p>
                                </div>
                            </div>
                            @break
                    @endswitch

                    {{-- Paiement : moyens de paiement du thème (checkout) --}}
                    @if ($canPay)
                        <div class="ocd-box ocd-box-white mt-2" id="paiement">
                            <h2 class="h4 mb-1">Payer {{ $payment->formattedAmount() }}</h2>
                            <p class="mb-4">Au nom de <strong>{{ $instructions['account_name'] }}</strong> · motif : <strong>{{ $booking->reference }}</strong></p>

                            <form method="POST" action="{{ route('bookings.pay', $booking->reference) }}" class="ocd-form">
                                @csrf
                                @if ($key)<input type="hidden" name="cle" value="{{ $key }}">@endif

                                <div class="woocommerce-checkout-payment">
                                    <ul class="wc_payment_methods payment_methods methods">
                                        @foreach ($instructions['numbers'] as $method => $number)
                                            @php($checked = old('method', 'tmoney') === $method)
                                            <li class="wc_payment_method">
                                                <input id="pay-{{ $method }}" type="radio" class="input-radio" name="method" value="{{ $method }}" @checked($checked)>
                                                <label for="pay-{{ $method }}">{{ $method === 'tmoney' ? 'T-Money' : 'Flooz' }}</label>
                                                <div class="payment_box">
                                                    <p class="mb-2">1. Envoyez <strong>{{ $payment->formattedAmount() }}</strong> à ce numéro :</p>
                                                    <div class="ocd-momo">
                                                        <a href="tel:{{ preg_replace('/\s+/', '', $number) }}" class="ocd-momo-number">{{ $number }}</a>
                                                        <button type="button" class="vs-btn style6 ocd-copy" data-copy="{{ preg_replace('/\s+/', '', $number) }}"><i class="far fa-copy me-1"></i> Copier</button>
                                                    </div>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <h3 class="h5 mt-4 mb-3">2. Renseignez la transaction</h3>
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label for="payer_phone">Numéro qui a payé</label>
                                        <input class="form-control @error('payer_phone') is-invalid @enderror" id="payer_phone" name="payer_phone" type="tel" inputmode="tel" required value="{{ old('payer_phone', $booking->user->phone) }}">
                                        @error('payer_phone')<div class="ocd-field-error">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label for="payer_reference">Référence (SMS reçu)</label>
                                        <input class="form-control @error('payer_reference') is-invalid @enderror" id="payer_reference" name="payer_reference" required autocomplete="off" placeholder="Ex. : MP231201.1234.A12345" value="{{ old('payer_reference') }}">
                                        @error('payer_reference')<div class="ocd-field-error">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <button type="submit" class="vs-btn style2"><i class="fas fa-paper-plane me-1"></i> J’ai payé, envoyer</button>
                            </form>

                            @if ($checkoutAvailable && $holdActive)
                                <form method="POST" action="{{ route('bookings.checkout', $booking->reference) }}" class="mt-3">
                                    @csrf
                                    @if ($key)<input type="hidden" name="cle" value="{{ $key }}">@endif
                                    <button type="submit" class="vs-btn"><i class="fas fa-credit-card me-1"></i> Payer en ligne (Mobile Money, carte)</button>
                                </form>
                            @endif

                            @if ($isPending)
                                <form method="POST" action="{{ route('bookings.cancel', $booking->reference) }}" class="mt-4" onsubmit="return confirm('Libérer cette place ?');">
                                    @csrf
                                    @if ($key)<input type="hidden" name="cle" value="{{ $key }}">@endif
                                    <button type="submit" class="ocd-link">Changer de date</button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="col-lg-4">
                    <aside class="ocd-box ocd-sticky">
                        <h3 class="h4 mb-2">Récapitulatif</h3>
                        <ul class="ocd-sum">
                            <li><span>Référence</span><strong>{{ $booking->reference }}</strong></li>
                            <li><span>Église locale / groupe</span><strong>{{ $booking->business->name }}</strong></li>
                            <li><span>Formule</span><strong>{{ $booking->package->name }}</strong></li>
                            <li><span>Participation</span><strong>{{ $booking->mode->getLabel() }}</strong></li>
                            <li><span>Paiement</span><strong>{{ $payment ? $payment->status->getLabel() : 'Crédit d’inscription' }}</strong></li>
                        </ul>
                        @if ($payment)
                            <div class="ocd-sum-total"><span>Montant</span><strong>{{ $payment->formattedAmount() }}</strong></div>
                        @endif
                        <p class="ocd-note"><strong>Précisions :</strong> {{ $booking->products }}</p>
                        <p class="ocd-note"><i class="fas fa-bookmark me-1"></i> Gardez ce lien : il permet de suivre votre inscription sans compte.</p>
                        <a href="https://wa.me/{{ $ocd['contact']['whatsapp'] }}?text={{ $waText }}" class="vs-btn style2 w-100 text-center mt-3" target="_blank" rel="noopener" data-event="cta_whatsapp">
                            <i class="fab fa-whatsapp me-1"></i> Besoin d’aide ?
                        </a>
                    </aside>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/booking-status.js') }}?v={{ filemtime(public_path('js/booking-status.js')) }}"></script>
@endpush
