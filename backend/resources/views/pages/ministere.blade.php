@extends('layouts.site')

@section('title', $ministere['nom'])
@section('description', $ministere['texte'].' — '.$eglise['nom'].', '.$eglise['convention'].'.')

@section('content')
    @include('partials.page-header', ['title' => $ministere['nom'], 'crumb' => 'Nos ministères'])

    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="row gx-60">
                <div class="col-lg-7 mb-40 mb-lg-0">
                    <div class="title-area">
                        <span class="sec-subtitle2"><i class="{{ $ministere['icon'] }} me-2"></i>{{ $ministere['public'] }}</span>
                        <h2 class="sec-title">{{ $ministere['nom'] }}</h2>
                        <p class="sec-text">{{ $ministere['description'] ?? $ministere['texte'] }}</p>
                    </div>
                    @if (! empty($ministere['verset']))
                        <blockquote class="sh-quote">« {{ $ministere['verset']['texte'] }} »<cite>{{ $ministere['verset']['reference'] }}</cite></blockquote>
                    @endif
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <a href="{{ route('contact') }}" class="vs-btn style5"><i class="fas fa-envelope me-1"></i>Nous écrire</a>
                        <a href="{{ route('servir') }}" class="vs-btn style2"><i class="fas fa-hands-helping me-1"></i>Rejoindre ce service</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="sh-card">
                        <h3 class="h4 mb-3">Informations pratiques</h3>
                        <ul class="sh-page-list">
                            <li><i class="fas fa-users"></i><div><strong>Public</strong><br><span class="sh-meta">{{ $ministere['public'] }}</span></div></li>
                            <li><i class="fas fa-user-tie"></i><div><strong>Responsable</strong><br><span class="sh-meta">{{ $ministere['responsable'] }}</span></div></li>
                            <li><i class="fas fa-calendar-alt"></i><div><strong>Rencontres</strong><br><span class="sh-meta">{{ $ministere['rencontres'] }}</span></div></li>
                            <li><i class="fas fa-map-marker-alt"></i><div><strong>Lieu</strong><br><span class="sh-meta">{{ $eglise['contact']['adresse_complete'] }}</span></div></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($autres->isNotEmpty())
        <section class="space" data-bg-src="{{ asset('assets/img/bg/price-bg-1-1.jpg') }}">
            <div class="container">
                <div class="title-area text-center">
                    <span class="sec-subtitle2"><i class="fas fa-users me-2"></i>Nos ministères</span>
                    <h2 class="sec-title">Découvrir aussi</h2>
                </div>
                <div class="row g-4 justify-content-center">
                    @foreach ($autres as $autre)
                        <div class="col-md-6 col-lg-4">
                            <div class="sh-ministere">
                                <span class="sh-ministere-icon"><i class="{{ $autre['icon'] }}"></i></span>
                                <p class="sh-meta mb-1">{{ $autre['public'] }}</p>
                                <h3><a class="text-inherit" href="{{ route('ministere.show', $autre['slug']) }}">{{ $autre['nom'] }}</a></h3>
                                <p>{{ $autre['texte'] }}</p>
                                <a href="{{ route('ministere.show', $autre['slug']) }}" class="sh-actu-more">Découvrir <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="text-center mt-4">
                    <a href="{{ route('ministeres') }}" class="vs-btn style5">Tous les ministères</a>
                </div>
            </div>
        </section>
    @endif
@endsection
