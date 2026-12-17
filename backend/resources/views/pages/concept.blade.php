@extends('layouts.site')

@section('title', 'Qui sommes-nous ?')
@section('description', 'Découvrez l’Église Baptiste SHALOM, membre de la Convention Baptiste du Togo et de l’Association AGAPE : notre histoire, notre vision, nos valeurs et notre équipe.')

@section('content')
    @include('partials.page-header', ['title' => 'Qui sommes-nous ?', 'crumb' => 'Notre identité'])

    {{-- Présentation --}}
    <section class="space-top space-extra-bottom" data-bg-src="{{ asset('assets/img/bg/ab-bg-2-1.png') }}">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-6 col-xl-5 mb-30 mb-lg-0">
                    <div class="img-box2">
                        <div class="img-2"><img src="{{ asset('assets/img/podcast/ab-2-shape-1.png') }}" alt=""></div>
                        <div class="img-1"><img src="{{ asset('assets/img/about/ab-2-1.jpg') }}" alt="Assemblée de l’Église Baptiste SHALOM" loading="lazy"></div>
                    </div>
                </div>
                <div class="col-lg-6 col-xl-6">
                    <div class="about-wrap1">
                        <div class="title-area">
                            <span class="sec-subtitle2"><i class="fas fa-church me-2"></i>Notre identité</span>
                            <h2 class="sec-title">Une maison de paix, une famille en Christ</h2>
                            <p class="sec-text">{{ $eglise['presentation'] }}</p>
                        </div>
                        <div class="sh-pastor">
                            <i class="fas fa-user-tie"></i>
                            <div>
                                <strong>{{ $eglise['pasteur']['nom'] }}</strong>
                                <p class="mb-0">{{ $eglise['pasteur']['titre'] }} — « {{ $eglise['pasteur']['mot'] }} »</p>
                            </div>
                        </div>
                        <span class="sh-meta d-inline-block mb-3"><i class="fas fa-globe-africa me-1"></i>{{ $eglise['convention'] }} · {{ $eglise['association'] }}</span>
                        <div class="row gx-3 align-items-center gy-3">
                            <div class="col-auto">
                                <a href="{{ route('contact') }}" class="vs-btn style5">Nous rendre visite</a>
                            </div>
                            <div class="col-auto">
                                <a href="{{ route('sermons') }}" class="watch-btn"><span class="play-btn"><i class="fal fa-microphone"></i></span> <span class="btn-text">Écouter les prédications</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Vision & mission --}}
    <section class="space" data-bg-src="{{ asset('assets/img/bg/price-bg-1-1.jpg') }}">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-bullseye me-2"></i>Notre vision &amp; notre mission</span>
                <h2 class="sec-title">Ce que Dieu nous appelle à être et à faire</h2>
            </div>
            <div class="sh-vision-box mb-40">
                <i class="fas fa-quote-left"></i>
                <p class="mb-0">{{ $eglise['vision'] }}</p>
            </div>
            <p class="sec-text text-center mx-auto mb-40" style="max-width:760px">{{ $eglise['mission']['texte'] }}</p>
            <div class="row g-4">
                @foreach ($eglise['mission']['axes'] as $axe)
                    <div class="col-sm-6 col-lg-3">
                        <div class="sh-ministere">
                            <span class="sh-ministere-icon"><i class="{{ $axe['icon'] }}"></i></span>
                            <h3 class="h4">{{ $axe['titre'] }}</h3>
                            <p class="mb-0">{{ $axe['texte'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Histoire & affiliations --}}
    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="row gx-60">
                <div class="col-lg-6 mb-40 mb-lg-0">
                    <div class="title-area">
                        <span class="sec-subtitle2"><i class="fas fa-history me-2"></i>Notre histoire</span>
                        <h2 class="sec-title">Une œuvre que Dieu a commencée</h2>
                    </div>
                    @foreach ($eglise['histoire'] as $paragraphe)
                        <p class="sec-text">{{ $paragraphe }}</p>
                    @endforeach
                </div>
                <div class="col-lg-6">
                    <div class="title-area">
                        <span class="sec-subtitle2"><i class="fas fa-handshake me-2"></i>Nos affiliations</span>
                        <h2 class="sec-title">En communion avec d’autres</h2>
                    </div>
                    <div class="row g-4">
                        @foreach ($eglise['affiliations'] as $affiliation)
                            <div class="col-sm-6">
                                <div class="sh-card">
                                    <span class="sh-badge-soft mb-2 d-inline-block">{{ $affiliation['role'] }}</span>
                                    <h3 class="h5">{{ $affiliation['nom'] }}</h3>
                                    <p class="mb-0">{{ $affiliation['texte'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Engagement / confession --}}
    <section class="position-relative space">
        <div class="about-shape1" data-bg-src="{{ asset('assets/img/bg/ab-shape-1-1.png') }}"></div>
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-md-6 col-xl-5 mb-30 mb-md-0">
                    <div class="title-area">
                        <span class="sec-subtitle2"><i class="fas fa-cross me-2"></i>Ce que nous croyons</span>
                        <h2 class="sec-title">Une foi ancrée dans la Parole</h2>
                        <p class="sec-text">Comme Église baptiste, nous confessons Jésus-Christ, mort et ressuscité pour nous, et nous reconnaissons la Bible comme la Parole de Dieu, seule règle de foi et de conduite.</p>
                    </div>
                    <div class="img-box1"><img src="{{ asset('assets/img/about/ab-1-1.jpg') }}" alt="Communauté de l’Église Baptiste SHALOM" loading="lazy"></div>
                </div>
                <div class="col-md-6">
                    <div class="media-wrap1">
                        @php
                            $croys = [
                                ['icon' => 'fas fa-cross', 'tag' => 'Jésus-Christ', 'meta' => 'Seigneur et Sauveur', 'title' => 'Il est le chemin, la vérité et la vie. En lui seul nous sommes sauvés, par grâce, au moyen de la foi.'],
                                ['icon' => 'fas fa-bible', 'tag' => 'La Bible', 'meta' => 'Écrite et inspirée', 'title' => 'Ancien et Nouveau Testament : la Parole de Dieu, lue, enseignée et vécue ensemble.'],
                                ['icon' => 'fas fa-water', 'tag' => 'Le baptême', 'meta' => 'Par immersion', 'title' => 'Nous pratiquons le baptême des croyants par immersion, signe de notre union à la mort et à la résurrection du Christ.'],
                                ['icon' => 'fas fa-hand-holding-heart', 'tag' => 'Le service', 'meta' => 'À l’exemple d’AGAPE', 'title' => 'Aimer Dieu et aimer son prochain : notre foi s’exprime dans le service concret des personnes.'],
                            ];
                        @endphp
                        @foreach ($croys as $croy)
                            <div class="media-style1">
                                <span class="play-btn"><i class="{{ $croy['icon'] }}"></i></span>
                                <div class="media-body">
                                    <div class="media-meta">{{ $croy['tag'] }} · {{ $croy['meta'] }}</div>
                                    <h3 class="media-title h5">{{ $croy['title'] }}</h3>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="hightlight-style1">
        <div class="hightlight-inner">
            <div class="hightlight-row">
                @foreach (['Adorer', 'Prier', 'S’aimer', 'Servir', 'Adorer', 'Prier', 'S’aimer', 'Servir'] as $word)
                    <div class="hightlight-text">{{ $word }}<img src="{{ asset('assets/img/icon/icon.svg') }}" alt=""></div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Valeurs --}}
    <section class="space">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-heart me-2"></i>Nos valeurs</span>
                <h2 class="sec-title">Ce qui nous tient et nous rassemble</h2>
            </div>
            <div class="row g-4">
                @foreach ($eglise['valeurs'] as $valeur)
                    <div class="col-md-6 col-lg-4">
                        <div class="sh-ministere">
                            <span class="sh-ministere-icon"><i class="{{ $valeur['icon'] }}"></i></span>
                            <h3 class="h4">{{ $valeur['titre'] }}</h3>
                            <p class="mb-0">{{ $valeur['texte'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Horaires des cultes --}}
    <section class="space" id="horaires" data-bg-src="{{ asset('assets/img/bg/price-bg-1-1.jpg') }}">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-clock me-2"></i>Horaires des cultes</span>
                <h2 class="sec-title">Nos rendez-vous hebdomadaires</h2>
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
        </div>
    </section>

    {{-- Équipe --}}
    <section class="space-top space-extra-bottom" id="equipe">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-users me-2"></i>Pasteur &amp; équipe</span>
                <h2 class="sec-title">Ceux qui portent le service</h2>
            </div>
            <div class="sh-pastor mb-40">
                <i class="fas fa-user-tie"></i>
                <div>
                    <strong>{{ $eglise['pasteur']['nom'] }} — {{ $eglise['pasteur']['titre'] }}</strong>
                    <p class="mb-0">« {{ $eglise['pasteur']['mot'] }} »</p>
                </div>
            </div>
            <div class="row g-4 justify-content-center">
                @foreach ($eglise['equipe'] as $membre)
                    <div class="col-sm-6 col-lg-4 col-xl">
                        <div class="sh-card text-center">
                            <span class="sh-ministere-icon mx-auto"><i class="fas fa-user"></i></span>
                            <h3 class="h5 mb-1">{{ $membre['nom'] }}</h3>
                            <p class="sh-meta mb-0">{{ $membre['role'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="space" data-bg-src="{{ asset('assets/img/bg/cta-bg-1-1.jpg') }}">
        <div class="container">
            <div class="row align-items-center justify-content-between text-center text-md-start">
                <div class="col-md-7 col-lg-6 mb-4 mb-md-0">
                    <div class="mb-2">@include('partials.logo', ['variant' => 'light'])</div>
                    <h2 class="mb-0 sec-title2 text-white">Au plaisir de vous accueillir</h2>
                </div>
                <div class="col-md-auto">
                    <a href="{{ route('contact') }}" class="vs-btn style2">Nous contacter</a>
                </div>
            </div>
        </div>
    </section>
@endsection
