@extends('layouts.site')

@section('description', 'OCD Live : réservez un live de 1 h 30 au studio de Lomé ou à distance et vendez en direct sur House of Challenge. Paiement T-Money et Flooz.')

@push('intro')
    @include('partials.intro')
@endpush

@php
    $modes = [
        'distance' => ['label' => 'À distance', 'icon' => 'fas fa-mobile-alt'],
        'presentiel' => ['label' => 'En présentiel', 'icon' => 'fas fa-video'],
    ];
    $beforeLaunch = $now->lt($opensOn);
@endphp

@section('content')

    {{-- Hero (hero-layout3) --}}
    <section class="vs-hero-wrapper hero-layout3" data-bg-src="{{ asset('assets/img/hero/hero-3-1.jpg') }}" data-overlay="title" data-opacity="8">
        <div class="container">
            <div class="row gx-80">
                <div class="col-lg-auto d-none d-lg-block">
                    <div class="hero-img"><img src="{{ asset('assets/img/hero/hero-i-3-1.svg') }}" alt=""></div>
                </div>
                <div class="col-lg">
                    <div class="hero-content">
                        <p class="hero-subtitle h1">Télé-achat en direct</p>
                        <h1 class="hero-title">Vendez en direct à toute l’Afrique</h1>
                        <p class="hero-text">1 h 30 de live · dès 15 000 FCFA</p>
                        <div class="hero-shape"><img src="{{ asset('assets/img/hero/hero-shape-3-1.svg') }}" alt=""></div>
                        <div class="hero-btn-group">
                            @foreach ($modes as $mode => $info)
                                <a href="{{ route('booking.wizard', ['mode' => $mode]) }}" class="vs-btn style4"><i class="{{ $info['icon'] }}"></i>{{ $info['label'] }}</a>
                            @endforeach
                            <a href="{{ route('pricing') }}" class="vs-btn style4"><i class="fas fa-tags"></i>Tarifs</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Les deux façons de passer en direct (podcast-style5) --}}
    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="title-area text-center text-xxl-start">
                <span class="sec-subtitle2"><img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt="">Deux façons de passer en direct</span>
                <h2 class="sec-title">À distance ou en présentiel ?</h2>
            </div>
            <div class="row">
                @php
                    $ways = [
                        [
                            'mode' => 'distance', 'title' => 'Live à distance', 'image' => 'assets/img/podcast/podcast-5-2.jpg', 'tags' => ['Partout', '1 h 30'],
                            'points' => [['Étape 1', 'Votre téléphone suffit', 'fas fa-mobile-alt'], ['Étape 2', 'Test de connexion la veille', 'fas fa-wifi'], ['Le jour J', 'Une animatrice porte votre live', 'fas fa-microphone']],
                            'button' => 'Réserver',
                        ],
                        [
                            'mode' => 'presentiel', 'title' => 'Live au studio', 'image' => 'assets/img/podcast/podcast-5-4.jpg', 'tags' => ['Lomé', '1 h 30'],
                            'points' => [['Étape 1', 'Venez avec vos produits', 'fas fa-box-open'], ['Étape 2', 'Caméras, lumière et régie prêtes', 'fas fa-video'], ['Le jour J', 'Votre prix et votre numéro à l’écran', 'fas fa-tv']],
                            'button' => 'Réserver',
                        ],
                    ];
                @endphp
                @foreach ($ways as $way)
                    <div class="col-xl-6">
                        <div class="podcast-style5">
                            <div class="podcast-img">
                                <a href="{{ route('booking.wizard', ['mode' => $way['mode']]) }}"><img src="{{ asset($way['image']) }}" alt="{{ $way['title'] }}" loading="lazy"></a>
                                <div class="podcast-category">
                                    @foreach ($way['tags'] as $tag)
                                        <a href="{{ route('booking.wizard', ['mode' => $way['mode']]) }}">{{ $tag }}</a>
                                    @endforeach
                                </div>
                            </div>
                            <div class="podcast-content">
                                <h3 class="podcast-title h2"><a class="text-inherit" href="{{ route('booking.wizard', ['mode' => $way['mode']]) }}">{{ $way['title'] }}</a></h3>
                                @foreach ($way['points'] as $point)
                                    <div class="media-style1">
                                        <span class="play-btn"><i class="{{ $point[2] }}"></i></span>
                                        <div class="media-body">
                                            <div class="media-meta"><a href="{{ route('booking.wizard', ['mode' => $way['mode']]) }}">{{ $point[0] }}</a></div>
                                            <h3 class="media-title h5">{{ $point[1] }}</h3>
                                        </div>
                                    </div>
                                @endforeach
                                <a href="{{ route('booking.wizard', ['mode' => $way['mode']]) }}" class="podcast-btn vs-btn"><span class="btn-text">{{ $way['button'] }}</span></a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Lancement (section CTA du thème + compte à rebours) --}}
    <section class="space ocd-launch" data-bg-src="{{ asset('assets/img/bg/cta-bg-3-1.jpg') }}">
        <div class="container text-center text-md-start">
            <div class="row gx-100 align-items-center justify-content-center justify-content-md-start">
                <div class="col-4 col-md-4 col-lg-auto col-xl-4 text-center mb-3 pb-3 pb-md-0 mb-md-0">
                    <img src="{{ asset('assets/img/icon/microphone-big.svg') }}" alt="">
                </div>
                <div class="col-md-8 col-lg">
                    @if ($beforeLaunch)
                        <span class="sec-subtitle2"><img class="icon" src="{{ asset('assets/img/icon/microphone-white.svg') }}" alt="">Premiers lives le {{ $opensOn->translatedFormat('j F Y') }}</span>
                        <h2 class="sec-title3 text-white pb-2 mb-4">Les premiers créneaux partent vite</h2>
                        <div class="countdown-style1">
                            <div class="countdown-area offer-counter" data-offer-date="{{ $opensOn->toIso8601String() }}">
                                <div class="countdown-item"><p class="countdown-number day">{{ (int) $now->diffInDays($opensOn) }}</p><span class="countdown-label">Jours</span></div>
                                <div class="countdown-item"><p class="countdown-number hour">00</p><span class="countdown-label">Heures</span></div>
                                <div class="countdown-item"><p class="countdown-number minute">00</p><span class="countdown-label">Min</span></div>
                                <div class="countdown-item"><p class="countdown-number seconds">00</p><span class="countdown-label">Sec</span></div>
                            </div>
                        </div>
                    @else
                        <span class="sec-subtitle2"><img class="icon" src="{{ asset('assets/img/icon/microphone-white.svg') }}" alt="">Calendrier en temps réel</span>
                        <h2 class="sec-title3 text-white pb-2 mb-xl-4 pb-xl-4">Trouvez votre créneau en quelques secondes</h2>
                    @endif
                    <a href="{{ route('booking.wizard') }}" class="vs-btn style2" data-ocd-choice>Voir le calendrier</a>
                </div>
            </div>
        </div>
    </section>

    {{-- 4 étapes (podcast-style7) --}}
    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt=""> Comment ça marche <img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt=""></span>
                <h2 class="sec-title">Réservé en 4 étapes</h2>
            </div>
            @php
                $steps = [
                    ['icon' => 'fas fa-hand-pointer', 'title' => 'Choisissez : à distance ou en présentiel', 'time' => '10 s', 'cta' => 'Choisir', 'url' => route('booking.wizard'), 'choice' => true],
                    ['icon' => 'fas fa-calendar-alt', 'title' => 'Prenez un jour et une heure libres', 'time' => '1 min', 'cta' => 'Calendrier', 'url' => route('booking.wizard'), 'choice' => true],
                    ['icon' => 'fas fa-tags', 'title' => 'Sélectionnez votre formule', 'time' => '30 s', 'cta' => 'Tarifs', 'url' => route('pricing'), 'choice' => false],
                    ['icon' => 'fas fa-mobile-alt', 'title' => 'Payez par T-Money ou Flooz : c’est réservé', 'time' => '2 min', 'cta' => 'Réserver', 'url' => route('booking.wizard'), 'choice' => true],
                ];
            @endphp
            <div class="row justify-content-center">
                @foreach ($steps as $i => $step)
                    <div class="podcast-style7 col-md-6 col-lg-12">
                        <div class="podcast-inner">
                            <div class="podcast-img"><img src="{{ asset('assets/img/podcast/podcast-7-'.($i + 1).'.jpg') }}" alt="" loading="lazy"></div>
                            <div class="podcast-content">
                                <a href="{{ $step['url'] }}" class="podcast-icon play-btn" @if ($step['choice']) data-ocd-choice @endif><i class="{{ $step['icon'] }}"></i></a>
                                <h3 class="podcast-title"><a class="text-inherit" href="{{ $step['url'] }}" @if ($step['choice']) data-ocd-choice @endif>{{ $step['title'] }}</a></h3>
                                <span class="podcast-author">Étape {{ $i + 1 }}</span>
                                <span class="podcast-episode">{{ $step['time'] }}</span>
                                <a href="{{ $step['url'] }}" class="vs-btn" @if ($step['choice']) data-ocd-choice @endif>{{ $step['cta'] }}</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Formules (price-plan du thème, un onglet par mode) --}}
    <section class="space-top space-extra-bottom" data-bg-src="{{ asset('assets/img/bg/price-bg-1-1.jpg') }}" id="formules">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt="">Nos formules<img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt=""></span>
                <h2 class="sec-title">Choisissez votre rythme</h2>
            </div>
            <div class="nav nav-tabs tabnav-style1" role="tablist">
                @foreach ($modes as $mode => $info)
                    <button class="nav-link {{ $loop->first ? 'active' : '' }}" id="tab-{{ $mode }}" data-bs-toggle="tab" data-bs-target="#pane-{{ $mode }}" type="button" role="tab" aria-controls="pane-{{ $mode }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $info['label'] }}</button>
                @endforeach
            </div>
            <div class="tab-content">
                @foreach ($modes as $mode => $info)
                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="pane-{{ $mode }}" role="tabpanel" aria-labelledby="tab-{{ $mode }}">
                        <div class="row justify-content-center">
                            @foreach ($packagesByMode[$mode] as $package)
                                <div class="col-md-6 col-lg-4">
                                    @include('partials.package-card', ['package' => $package, 'mode' => $mode, 'index' => $loop->index])
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center">
                <a href="{{ route('pricing') }}" class="vs-btn style5">Toutes les formules</a>
            </div>
        </div>
    </section>

    {{-- Bandeau défilant du thème --}}
    <div class="hightlight-style1">
        <div class="hightlight-inner">
            <div class="hightlight-row">
                @foreach (['Présentez', 'Vendez', 'En direct', 'Présentez', 'Vendez', 'En direct', 'Présentez', 'Vendez'] as $word)
                    <div class="hightlight-text">{{ $word }}<img src="{{ asset('assets/img/icon/icon.svg') }}" alt=""></div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Pourquoi OCD Live (img-box3 + list-style2) --}}
    <section class="space">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-auto col-lg-5 col-xl-6 pb-3 pb-lg-0 mb-4 mb-lg-0">
                    <div class="img-box3">
                        @foreach (range(1, 6) as $n)
                            <div class="img-{{ $n }}"><img src="{{ asset('assets/img/about/ab-3-'.$n.'.png') }}" alt=""></div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-7 col-xl-6">
                    <div class="title-area">
                        <span class="sec-subtitle2"><img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt="">Le marketing avant la vente</span>
                        <h2 class="sec-title">Les clients vous appellent en direct</h2>
                    </div>
                    <div class="list-style2">
                        <ul class="list-unstyled">
                            <li>Votre produit et votre prix à l’écran</li>
                            <li>Votre numéro et votre adresse affichés</li>
                            <li>100 % de vos ventes pour vous</li>
                        </ul>
                    </div>
                    <a href="{{ route('concept') }}" class="vs-btn style5">Découvrir le concept</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Questions fréquentes (accordion-style1) --}}
    <section class="space-bottom">
        <div class="container">
            <div class="row gx-60 align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <div class="title-area">
                        <span class="sec-subtitle"><img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt="">Questions fréquentes</span>
                        <h2 class="sec-title">Tout savoir avant votre premier live</h2>
                    </div>
                    <a href="{{ route('faq') }}" class="vs-btn style5">Toutes les questions</a>
                </div>
                <div class="col-lg-7">
                    @include('partials.faq-accordion', ['items' => $faq, 'id' => 'faq-home'])
                </div>
            </div>
        </div>
    </section>

@endsection
