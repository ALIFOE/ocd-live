@extends('layouts.site')

@section('title', 'Espace médias')
@section('description', 'Espace médias de l’Église Baptiste SHALOM : culte en direct, prédications, chaîne YouTube, Facebook et toutes les plateformes pour suivre l’église.')

@section('content')
    @include('partials.page-header', ['title' => 'Espace médias', 'crumb' => 'Direct, prédications & plateformes'])

    {{-- Direct --}}
    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="row gx-60 align-items-center">
                <div class="col-lg-6 mb-30 mb-lg-0">
                    <div class="title-area">
                        <span class="sec-subtitle2"><i class="fas fa-broadcast-tower me-2"></i>Culte en direct</span>
                        <h2 class="sec-title">{{ $eglise['medias']['direct']['titre'] }}</h2>
                        <p class="sec-text">{{ $eglise['medias']['direct']['texte'] }}</p>
                        <p class="sh-meta mb-3"><i class="fas fa-clock me-1"></i>{{ $eglise['medias']['direct']['horaire'] }}</p>
                        @if (! empty($eglise['medias']['direct']['actif']) && $eglise['medias']['direct']['url'] !== '#')
                            <a href="{{ $eglise['medias']['direct']['url'] }}" class="vs-btn style2" target="_blank" rel="noopener"><i class="fab fa-youtube"></i>Regarder le direct</a>
                        @else
                            <p class="sh-meta mb-3"><i class="fas fa-info-circle me-1"></i>Le lien du direct sera publié ici et dans les actualités dès l’ouverture de la retransmission.</p>
                            <a href="{{ route('actualites.index') }}" class="vs-btn style5">Voir les actualités</a>
                        @endif
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="sh-media-feature" data-bg-src="{{ asset('assets/img/podcast/podcast-5-1.jpg') }}">
                        <div class="sh-media-overlay">
                            <span class="sh-media-live"><i class="fas fa-circle me-2"></i>En direct chaque dimanche</span>
                            <h3 class="h2 text-white">{{ $eglise['nom'] }}</h3>
                            <p class="mb-0">{{ $eglise['cultes'][0]['titre'] }} · {{ $eglise['cultes'][0]['jour'] }} {{ $eglise['cultes'][0]['heure'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Plateformes --}}
    <section class="space" data-bg-src="{{ asset('assets/img/bg/price-bg-1-1.jpg') }}">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-globe me-2"></i>Nos plateformes</span>
                <h2 class="sec-title">Suivez la vie de l’église où que vous soyez</h2>
                <p class="sec-text mx-auto" style="max-width:680px">{{ $eglise['medias']['intro'] }}</p>
            </div>
            <div class="row g-4">
                @foreach ($eglise['medias']['plateformes'] as $plateforme)
                    @php($url = \Illuminate\Support\Str::startsWith($plateforme['url'], ['http://', 'https://']) ? $plateforme['url'] : (in_array($plateforme['url'], ['sermons', 'pricing', 'actualites', 'giving'], true) ? route($plateforme['url'] === 'pricing' ? 'pricing' : $plateforme['url']) : '#'))
                    <div class="col-md-6 col-lg-3">
                        <div class="sh-ministere">
                            <span class="sh-ministere-icon"><i class="{{ $plateforme['icon'] }}"></i></span>
                            <h3 class="h4">{{ $plateforme['nom'] }}</h3>
                            <p>{{ $plateforme['texte'] }}</p>
                            <a href="{{ $url }}" class="sh-actu-more" @if ($url !== '#') target="_blank" rel="noopener" @endif>{{ $plateforme['libelle'] }} <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Dernières prédications --}}
    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="row align-items-end mb-30">
                <div class="col-lg-8">
                    <div class="title-area mb-0">
                        <span class="sec-subtitle2"><i class="fas fa-microphone me-2"></i>À écouter</span>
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
@endsection
