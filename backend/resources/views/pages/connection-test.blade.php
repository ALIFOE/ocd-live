@extends('layouts.site')

@section('title', 'Test de connexion')
@section('description', 'Vérifiez votre caméra, votre micro et votre débit avant de participer en ligne à un événement de l’Église Baptiste SHALOM.')
@section('hide_cta', true)

@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    @include('partials.page-header', ['title' => 'Test de connexion'])

    <section class="space">
        <div class="container">
            <div class="row gx-60">
                <div class="col-lg-7 mb-5 mb-lg-0">
                    <div class="ocd-box" id="conn-test"
                         data-upload="{{ route('api.v1.connection-test.upload') }}"
                         data-ping="{{ url('/up') }}"
                         data-save="{{ $booking ? route('api.v1.bookings.connection-test', $booking->reference) : '' }}"
                         data-key="{{ $key }}"
                         data-download="{{ asset('assets/img/hero/hero-3-1.jpg') }}">
                        <div class="title-area mb-4">
                            <span class="sec-subtitle2"><img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt="">Participation en ligne</span>
                            <h2 class="sec-title h3 mb-2">Prêt pour l’événement en ligne ?</h2>
                            @if ($booking)
                                <p class="mb-0">Inscription <strong>{{ $booking->reference }}</strong> · {{ $booking->scheduleLabel() }}. Le résultat est enregistré avec votre inscription.</p>
                            @else
                                <p class="mb-0">Faites le test depuis l’appareil et l’endroit d’où vous participerez.</p>
                            @endif
                        </div>

                        <div class="ocd-video">
                            <video id="ct-video" playsinline muted autoplay></video>
                            <div class="ocd-video-ph" id="ct-placeholder"><i class="fas fa-video"></i><span>Aperçu caméra</span></div>
                        </div>
                        <div class="ocd-meter" aria-label="Niveau du micro"><div id="ct-meter"></div></div>

                        <ul class="ocd-tests">
                            <li id="ct-camera"><i class="far fa-circle"></i> Caméra</li>
                            <li id="ct-mic"><i class="far fa-circle"></i> Micro</li>
                            <li id="ct-latency"><i class="far fa-circle"></i> Temps de réponse</li>
                            <li id="ct-download"><i class="far fa-circle"></i> Débit descendant</li>
                            <li id="ct-upload"><i class="far fa-circle"></i> Débit montant (le plus important)</li>
                        </ul>

                        <div class="alert" id="ct-result" hidden></div>
                        <button type="button" class="vs-btn style2" id="ct-start"><i class="fas fa-play me-1"></i> Lancer le test</button>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="title-area">
                        <span class="sec-subtitle2"><img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt="">Astuces</span>
                        <h2 class="sec-title h3">Une connexion stable</h2>
                    </div>
                    <div class="list-style2">
                        <ul class="list-unstyled">
                            <li>Débit montant d’au moins 1,5 Mb/s</li>
                            <li>Téléphone chargé et branché</li>
                            <li>Appareil stable, Wi-Fi ou données solides</li>
                            <li>Endroit calme et bien éclairé</li>
                            <li>Casque ou écouteurs si possible</li>
                        </ul>
                    </div>
                    <p>Si votre connexion coupe, reconnectez-vous simplement au lien de l’événement.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/connection-test.js') }}?v={{ filemtime(public_path('js/connection-test.js')) }}"></script>
@endpush
