@extends('layouts.site')

@section('description', 'Église Baptiste SHALOM — Convention Baptiste du Togo, Association AGAPE. Horaires des cultes, prédications, actualités, ministères, événements et dons à Lomé, Togo.')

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
                            <p class="sec-text mb-0"><strong>Notre vision :</strong> {{ $eglise['vision'] }}</p>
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
                                <a href="{{ route('concept') }}" class="vs-btn style5">Qui sommes-nous ?</a>
                            </div>
                            <div class="col-auto">
                                <a href="{{ route('formations') }}" class="vs-btn style2">Nos formations</a>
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
                        <div class="sh-horaire {{ ! empty($culte['principal']) ? 'is-main' : '' }}">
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
                <p class="sec-text mx-auto" style="max-width:680px">Des enfants aux aînés, chaque génération est accompagnée et équipée pour servir.</p>
            </div>
            <div class="row g-4">
                @foreach ($eglise['ministeres'] as $min)
                    <div class="col-sm-6 col-lg-3">
                        <div class="sh-ministere">
                            <span class="sh-ministere-icon"><i class="{{ $min['icon'] }}"></i></span>
                            <p class="sh-meta mb-1">{{ $min['public'] }}</p>
                            <h3 class="h4"><a class="text-inherit" href="{{ route('ministere.show', $min['slug']) }}">{{ $min['nom'] }}</a></h3>
                            <p>{{ $min['texte'] }}</p>
                            <a href="{{ route('ministere.show', $min['slug']) }}" class="sh-actu-more">Découvrir <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('ministeres') }}" class="vs-btn style5">Tous les ministères</a>
            </div>
        </div>
    </section>

    {{-- Groupes de maison (familles de proximité) --}}
    <section class="space sh-section-soft" data-bg-src="{{ asset('assets/img/bg/cta-bg-3-1.jpg') }}">
        <div class="container">
            <div class="row gx-60 align-items-center">
                <div class="col-lg-6 mb-30 mb-lg-0">
                    <div class="title-area mb-0">
                        <span class="sec-subtitle2"><i class="fas fa-home me-2"></i>Groupes de maison</span>
                        <h2 class="sec-title">Une grande famille, des maisons de paix</h2>
                        <p class="sec-text">{{ $eglise['groupes']['intro'] }}</p>
                        <blockquote class="sh-quote">{{ $eglise['groupes']['vision'] }}<cite>{{ $eglise['groupes']['vision_ref'] }}</cite></blockquote>
                        <a href="{{ route('groupes') }}" class="vs-btn style2">Rejoindre un groupe de maison</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-4">
                        @foreach (array_slice($eglise['groupes']['formules'], 0, 4) as $formule)
                            <div class="col-sm-6">
                                <div class="sh-ministere">
                                    <span class="sh-ministere-icon"><i class="{{ $formule['icon'] }}"></i></span>
                                    <h3 class="h5">{{ $formule['nom'] }}</h3>
                                    <p class="sh-meta mb-1">{{ $formule['public'] }}</p>
                                    <p class="mb-0">{{ $formule['texte'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Formations --}}
    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="row align-items-end mb-30">
                <div class="col-lg-8">
                    <div class="title-area mb-0">
                        <span class="sec-subtitle2"><i class="fas fa-user-graduate me-2"></i>Nos formations</span>
                        <h2 class="sec-title">Grandir dans la connaissance de Christ</h2>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('formations') }}" class="vs-btn style5">Toutes les formations</a>
                </div>
            </div>
            <div class="row g-4">
                @foreach (array_slice($eglise['formations']['parcours'], 0, 3) as $parcours)
                    <div class="col-md-6 col-lg-4">
                        <div class="sh-ministere">
                            <span class="sh-ministere-icon"><i class="{{ $parcours['icon'] }}"></i></span>
                            <p class="sh-meta mb-1">{{ $parcours['public'] }} · {{ $parcours['duree'] }}</p>
                            <h3 class="h4">{{ $parcours['nom'] }}</h3>
                            <p class="mb-0">{{ $parcours['texte'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Témoignages --}}
    <section class="space" data-bg-src="{{ asset('assets/img/bg/price-bg-1-1.jpg') }}">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-quote-left me-2"></i>Témoignages</span>
                <h2 class="sec-title">Ce que Dieu a fait pour nous</h2>
                <p class="sec-text mx-auto" style="max-width:680px">{{ $eglise['temoignages']['intro'] }}</p>
            </div>
            <div class="row g-4">
                @foreach ($eglise['temoignages']['liste'] as $temoignage)
                    <div class="col-md-6 col-lg-4">
                        <div class="sh-temoignage">
                            <span class="sh-badge-soft mb-3 d-inline-block">{{ $temoignage['categorie'] }}</span>
                            <h3 class="h4">{{ $temoignage['titre'] }}</h3>
                            <p>« {{ $temoignage['texte'] }} »</p>
                            <div class="sh-temoignage-auteur">
                                <img src="{{ asset($temoignage['image']) }}" alt="{{ $temoignage['nom'] }}" loading="lazy">
                                <div>
                                    <strong>{{ $temoignage['nom'] }}</strong>
                                    <span>{{ $temoignage['role'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('temoignages') }}" class="vs-btn style5">Tous les témoignages</a>
            </div>
        </div>
    </section>

    {{-- Actualités --}}
    @if ($actualites->isNotEmpty())
        <section class="space-top space-extra-bottom" id="actualites">
            <div class="container">
                <div class="row align-items-end mb-30">
                    <div class="col-lg-8">
                        <div class="title-area mb-0">
                            <span class="sec-subtitle2"><i class="fas fa-newspaper me-2"></i>Actualités</span>
                            <h2 class="sec-title">Les nouvelles de l’église</h2>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('actualites.index') }}" class="vs-btn style5">Toutes les actualités</a>
                    </div>
                </div>
                <div class="row g-4">
                    @foreach ($actualites as $actualite)
                        <div class="col-md-6 col-lg-4">
                            @include('partials.actu-card', ['actualite' => $actualite])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Espace médias & prédications --}}
    <section class="space" id="predications" data-bg-src="{{ asset('assets/img/bg/bg-pod-3-1.jpg') }}">
        <div class="container">
            <div class="row gx-60 align-items-center mb-40">
                <div class="col-lg-7">
                    <div class="title-area mb-0">
                        <span class="sec-subtitle2"><i class="fas fa-microphone me-2"></i>Espace médias &amp; prédications</span>
                        <h2 class="sec-title">La Parole enseignée, où que vous soyez</h2>
                        <p class="sec-text">{{ $eglise['medias']['intro'] }}</p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('medias') }}" class="vs-btn style2"><i class="fas fa-broadcast-tower me-1"></i>Espace médias</a>
                            <a href="{{ route('sermons') }}" class="vs-btn style5">Toutes les prédications</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="sh-card">
                        <h3 class="h5 mb-2"><i class="fas fa-broadcast-tower me-2"></i>{{ $eglise['medias']['direct']['titre'] }}</h3>
                        <p class="sh-meta mb-1"><i class="fas fa-clock me-1"></i>{{ $eglise['medias']['direct']['horaire'] }}</p>
                        <p class="mb-0">{{ $eglise['medias']['direct']['texte'] }}</p>
                    </div>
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

    {{-- Nos églises / adresses --}}
    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-map-marker-alt me-2"></i>Nos églises</span>
                <h2 class="sec-title">Une famille, plusieurs adresses</h2>
                <p class="sec-text mx-auto" style="max-width:700px">{{ $eglise['nos_eglises']['intro'] }}</p>
            </div>
            <div class="row g-4">
                @foreach (array_slice($eglise['nos_eglises']['liste'], 0, 3) as $egliseLieu)
                    <div class="col-md-6 col-lg-4">
                        <div class="sh-eglise {{ ! empty($egliseLieu['principal']) ? 'is-main' : '' }}">
                            <span class="sh-eglise-type">{{ $egliseLieu['type'] }}</span>
                            <h3 class="h4">{{ $egliseLieu['nom'] }}</h3>
                            <p class="sh-meta mb-2"><i class="fas fa-map-marker-alt me-1"></i>{{ $egliseLieu['adresse'] }}</p>
                            <p class="mb-2"><i class="fas fa-clock me-1"></i>{{ $egliseLieu['cultes'] }}</p>
                            <p class="sh-meta mb-0"><i class="fas fa-user-tie me-1"></i>{{ $egliseLieu['responsable'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('churches') }}" class="vs-btn style5">Toutes nos adresses</a>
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
