@extends('layouts.site')

@section('title', 'Prédications')
@section('description', 'Écoutez et regardez les prédications de l’Église Baptiste SHALOM — Convention Baptiste du Togo, Association AGAPE. Enseignements bibliques récents.')

@section('content')
    @include('partials.page-header', ['title' => 'Prédications', 'crumb' => 'La Parole enseignée'])

    {{-- À la une --}}
    @if ($featured)
        @php($lien = $featured['lien'] && $featured['lien'] !== '#' ? $featured['lien'] : '#')
        <section class="space-top space-extra-bottom">
            <div class="container">
                <div class="row gx-60 align-items-center">
                    <div class="col-lg-6 mb-30 mb-lg-0">
                        <div class="img-box2">
                            <div class="img-2"><img src="{{ asset('assets/img/podcast/ab-2-shape-1.png') }}" alt=""></div>
                            <div class="img-1"><img src="{{ asset($featured['image']) }}" alt="{{ $featured['titre'] }}" loading="lazy"></div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="title-area mb-0">
                            <span class="sec-subtitle2"><i class="fas fa-microphone me-2"></i>À la une · {{ $featured['serie'] }}</span>
                            <h2 class="sec-title">{{ $featured['titre'] }}</h2>
                            <p class="sec-text">{{ $featured['resume'] }}</p>
                            <ul class="list-unstyled sh-meta mb-4">
                                <li><i class="fas fa-user me-2"></i>{{ $featured['predicateur'] }}</li>
                                <li><i class="fas fa-calendar-alt me-2"></i>{{ \Carbon\CarbonImmutable::parse($featured['date'])->translatedFormat('j F Y') }}</li>
                                <li><i class="fas fa-clock me-2"></i>{{ $featured['duree'] }}</li>
                            </ul>
                            <a href="{{ $lien }}" class="vs-btn style2" @if ($lien !== '#') target="_blank" rel="noopener" @endif><i class="fab fa-youtube"></i>Regarder la prédication</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Liste --}}
    <section class="space">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-bible me-2"></i>Archives</span>
                <h2 class="sec-title">Tous les enseignements</h2>
            </div>
            <div class="row g-4">
                @foreach ($sermons as $sermon)
                    @php($lien = $sermon['lien'] && $sermon['lien'] !== '#' ? $sermon['lien'] : '#')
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
                                <span class="sh-meta d-block mb-3"><i class="fas fa-microphone me-1"></i>{{ $sermon['predicateur'] }}</span>
                                <a href="{{ $lien }}" class="vs-btn" @if ($lien !== '#') target="_blank" rel="noopener" @endif>Écouter</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <p class="sh-meta mb-3">Retrouvez chaque semaine les vidéos et audios sur notre chaîne YouTube.</p>
                <a href="{{ $eglise['contact']['reseaux']['youtube'] }}" class="vs-btn style2" target="_blank" rel="noopener"><i class="fab fa-youtube"></i>Notre chaîne YouTube</a>
            </div>
        </div>
    </section>
@endsection
