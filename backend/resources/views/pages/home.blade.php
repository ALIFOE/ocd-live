@extends('layouts.site')

@section('description', 'Église Baptiste SHALOM — Convention Baptiste du Togo, Association AGAPE. Horaires des cultes, prédications, événements et dons à Lomé, Togo.')

@section('content')

    {{-- Hero --}}
    <section class="vs-hero-wrapper hero-layout3" data-bg-src="{{ asset('assets/img/hero/hero-3-1.jpg') }}" data-overlay="title" data-opacity="7">
        <div class="container">
            <div class="row gx-80">
                <div class="col-lg">
                    <div class="hero-content">
                        <p class="hero-subtitle h1">{{ $eglise['nom'] }}</p>
                        <h1 class="hero-title">{{ $eglise['signature'] }}</h1>
                        <p class="hero-text">{{ $eglise['convention'] }} · {{ $eglise['association'] }}</p>
                        <div class="hero-shape"><img src="{{ asset('assets/img/hero/hero-shape-3-1.svg') }}" alt=""></div>
                        <div class="hero-btn-group">
                            <a href="{{ route('concept') }}" class="vs-btn style2"><i class="fas fa-church"></i>Découvrir notre église</a>
                            <a href="#horaires" class="vs-btn style4"><i class="fas fa-calendar-alt"></i>Horaires des cultes</a>
                            <a href="{{ route('giving') }}" class="vs-btn style4"><i class="fas fa-hand-holding-heart"></i>Faire un don</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Verset du mois --}}
    <div class="sh-verse-bar">
        <div class="container">
            <p class="mb-0"><i class="fas fa-quote-left me-3"></i>« {{ $eglise['verset']['texte'] }} » <span class="sh-verse-ref">— {{ $eglise['verset']['reference'] }}</span></p>
        </div>
    </div>

    {{-- Bienvenue + mot du pasteur --}}
    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="row justify-content-between align-items-center gx-60">
                <div class="col-lg-6 mb-30 mb-lg-0">
                    <div class="img-box2">
                        <div class="img-2"><img src="{{ asset('assets/img/podcast/ab-2-shape-1.png') }}" alt=""></div>
                        <div class="img-1"><img src="{{ asset('assets/img/about/ab-2-1.jpg') }}" alt="Assemblée de l’Église Baptiste SHALOM" loading="lazy"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-wrap1">
                        <div class="title-area">
                            <span class="sec-subtitle2"><i class="fas fa-dove me-2"></i>Bienvenue chez vous</span>
                            <h2 class="sec-title">Une Église qui vous accueille tels que vous êtes</h2>
                            <p class="sec-text">{{ $eglise['presentation'] }}</p>
                        </div>
                        <div class="sh-pastor">
                            <i class="fas fa-user-tie"></i>
                            <div>
                                <strong>Le mot du pasteur</strong>
                                <p class="mb-0">« {{ $eglise['pasteur']['mot'] }} »</p>
                                <span>{{ $eglise['pasteur']['nom'] }}, {{ $eglise['pasteur']['titre'] }}</span>
                            </div>
                        </div>
                        <div class="row gx-3 align-items-center gy-3">
                            <div class="col-auto">
                                <a href="{{ route('concept') }}" class="vs-btn style5">Notre histoire &amp; nos valeurs</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Horaires des cultes --}}
    <section class="space" id="horaires" data-bg-src="{{ asset('assets/img/bg/price-bg-1-1.jpg') }}">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-clock me-2"></i>Horaires des cultes<i class="fas fa-clock ms-2"></i></span>
                <h2 class="sec-title">Venez à la rencontre de Dieu avec nous</h2>
                <p class="sec-text mx-auto" style="max-width:680px">Nos portes sont ouvertes à tous : membres, visiteurs, familles, jeunes et enfants.</p>
            </div>
            <div class="row g-4 justify-content-center">
                @foreach ($eglise['cultes'] as $culte)
                    <div class="col-md-6 col-xl-3">
                        <div class="sh-horaire {{ !empty($culte['principal']) ? 'is-main' : '' }}">
                            <span class="sh-horaire-icon"><i class="{{ $culte['icon'] }}"></i></span>
                            <p class="sh-horaire-day">{{ $culte['jour'] }}</p>
                            <h3 class="sh-horaire-time">{{ $culte['heure'] }}</h3>
                            <h4 class="sh-horaire-title">{{ $culte['titre'] }}</h4>
                            <p class="mb-0">{{ $culte['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('contact') }}" class="vs-btn style5"><i class="fas fa-map-marker-alt"></i>Comment venir ?</a>
            </div>
        </div>
    </section>

    {{-- Ministères --}}
    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-users me-2"></i>Nos ministères</span>
                <h2 class="sec-title">Chacun a sa place, chacun a un service</h2>
            </div>
            <div class="row g-4">
                @foreach ($eglise['ministeres'] as $min)
                    <div class="col-md-6 col-lg-4">
                        <div class="sh-ministere">
                            <span class="sh-ministere-icon"><i class="{{ $min['icon'] }}"></i></span>
                            <h3 class="h4">{{ $min['nom'] }}</h3>
                            <p class="mb-2">{{ $min['texte'] }}</p>
                            <span class="sh-meta"><i class="fas fa-user me-1"></i>{{ $min['responsable'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Prédications récentes --}}
    <section class="space" id="predications">
        <div class="container">
            <div class="row align-items-end mb-30">
                <div class="col-lg-8">
                    <div class="title-area mb-0">
                        <span class="sec-subtitle2"><i class="fas fa-bible me-2"></i>La Parole enseignée</span>
                        <h2 class="sec-title">Dernières prédications</h2>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('sermons') }}" class="vs-btn style5">Toutes les prédications</a>
                </div>
            </div>
            <div class="row g-4">
                @foreach ($sermons as $sermon)
                    @php($lien = $sermon['lien'] && $sermon['lien'] !== '#' ? $sermon['lien'] : route('sermons'))
                    <div class="col-md-6 col-lg-4">
                        <div class="podcast-style5 sh-sermon">
                            <div class="podcast-img">
                                <a href="{{ $lien }}"><img src="{{ asset($sermon['image']) }}" alt="{{ $sermon['titre'] }}" loading="lazy"></a>
                                <div class="podcast-category"><a href="{{ route('sermons') }}">{{ $sermon['serie'] }}</a></div>
                            </div>
                            <div class="podcast-content">
                                <div class="podcast-meta mb-2">
                                    <a href="{{ route('sermons') }}"><i class="fas fa-calendar-alt me-1"></i>{{ \Carbon\CarbonImmutable::parse($sermon['date'])->translatedFormat('j F Y') }}</a>
                                    <a href="{{ route('sermons') }}"><i class="fas fa-clock me-1"></i>{{ $sermon['duree'] }}</a>
                                </div>
                                <h3 class="podcast-title h4"><a class="text-inherit" href="{{ $lien }}">{{ $sermon['titre'] }}</a></h3>
                                <p>{{ $sermon['resume'] }}</p>
                                <span class="sh-meta"><i class="fas fa-microphone me-1"></i>{{ $sermon['predicateur'] }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Événements à venir --}}
    <section class="space" data-bg-src="{{ asset('assets/img/bg/cta-bg-3-1.jpg') }}">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-calendar-check me-2"></i>Agenda</span>
                <h2 class="sec-title">Événements à venir</h2>
            </div>
            <div class="row g-4">
                @foreach ($evenements as $event)
                    @php($d = \Carbon\CarbonImmutable::parse($event['date']))
                    <div class="col-lg-4">
                        <div class="sh-event">
                            <div class="sh-event-date">
                                <span class="day">{{ $d->format('d') }}</span>
                                <span class="month">{{ $d->translatedFormat('M') }}</span>
                            </div>
                            <div class="sh-event-body">
                                <h3 class="h4"><a class="text-inherit" href="{{ route('booking.wizard') }}">{{ $event['titre'] }}</a></h3>
                                <p class="mb-2">{{ $event['resume'] }}</p>
                                <ul class="list-unstyled sh-meta mb-0">
                                    <li><i class="fas fa-clock me-1"></i>{{ $event['heure'] }}</li>
                                    <li><i class="fas fa-map-marker-alt me-1"></i>{{ $event['lieu'] }}</li>
                                    <li><i class="fas fa-ticket-alt me-1"></i>{{ $event['entree'] }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('pricing') }}" class="vs-btn style5">Tous les événements</a>
                <a href="{{ route('booking.wizard') }}" class="vs-btn style2 ms-2">S’inscrire</a>
            </div>
        </div>
    </section>

    {{-- Dons --}}
    <section class="space">
        <div class="container">
            <div class="row align-items-center gx-60">
                <div class="col-lg-6 mb-30 mb-lg-0">
                    <div class="title-area mb-0">
                        <span class="sec-subtitle2"><i class="fas fa-hand-holding-heart me-2"></i>Soutenir l’œuvre de Dieu</span>
                        <h2 class="sec-title">Donner, c’est semer dans les vies</h2>
                        <p class="sec-text">{{ $eglise['dons']['intro'] }}</p>
                        <blockquote class="sh-quote">« {{ $eglise['dons']['verset']['texte'] }} »<cite>{{ $eglise['dons']['verset']['reference'] }}</cite></blockquote>
                        <a href="{{ route('giving') }}" class="vs-btn style2"><i class="fas fa-hand-holding-heart"></i>Faire un don</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="img-box2">
                        <div class="img-2"><img src="{{ asset('assets/img/podcast/pod-shape-1-1.png') }}" alt=""></div>
                        <div class="img-1"><img src="{{ asset('assets/img/about/ab-1-1.jpg') }}" alt="Communauté de l’Église Baptiste SHALOM" loading="lazy"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="space-bottom">
        <div class="container">
            <div class="row gx-60 align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <div class="title-area">
                        <span class="sec-subtitle"><i class="fas fa-question-circle me-2"></i>Questions fréquentes</span>
                        <h2 class="sec-title">Vous venez pour la première fois ?</h2>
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
