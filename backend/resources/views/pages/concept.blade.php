@extends('layouts.site')

@section('title', 'Le concept')
@section('description', 'OCD Live, la chaîne de télé-achat africaine à la demande : réserver, diffuser, être contacté. Studio à Lomé, lives à distance, diffusion sur House of Challenge.')

@section('content')
    @include('partials.page-header', ['title' => 'Le concept'])

    {{-- À propos (img-box2 + about-wrap1) --}}
    <section class="space-top space-extra-bottom" data-bg-src="{{ asset('assets/img/bg/ab-bg-2-1.png') }}">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-6 col-xl-5 mb-30 mb-lg-0">
                    <div class="img-box2">
                        <div class="img-2"><img src="{{ asset('assets/img/podcast/ab-2-shape-1.png') }}" alt=""></div>
                        <div class="img-1"><img src="{{ asset('assets/img/about/ab-2-1.jpg') }}" alt="Plateau du studio OCD Live"></div>
                    </div>
                </div>
                <div class="col-lg-6 col-xl-6">
                    <div class="about-wrap1">
                        <div class="title-area">
                            <span class="sec-subtitle2"><img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt="">Le marketing avant la vente</span>
                            <h2 class="sec-title">Un studio de vente partagé, ouvert à tous</h2>
                            <p class="sec-text">Vous louez 1 h 30 de direct au studio de Lomé, ou à distance. Vous présentez vos produits sur <strong>{{ $ocd['channel'] }}</strong> ; votre prix et votre numéro restent à l’écran. Les clients vous appellent.</p>
                        </div>
                        <div class="row gx-3 align-items-center gy-3">
                            <div class="col-auto">
                                <a href="{{ route('booking.wizard') }}" class="vs-btn style5" data-ocd-choice>Réserver mon live</a>
                            </div>
                            <div class="col-auto">
                                <a href="{{ route('pricing') }}" class="watch-btn"><span class="play-btn"><i class="fal fa-tags"></i></span> <span class="btn-text">Voir les tarifs</span></a>
                            </div>
                        </div>
                        <div class="media-style2">
                            <div class="media-avater">
                                @foreach (range(1, 3) as $n)
                                    <img src="{{ asset('assets/img/about/avater-1-'.$n.'.png') }}" alt="">
                                @endforeach
                            </div>
                            <div class="media-body">
                                <span class="media-title">100 %</span>
                                <p class="media-text">de vos ventes pour vous</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Trois couches (media-wrap1 + media-style1) --}}
    <section class="position-relative space">
        <div class="about-shape1" data-bg-src="{{ asset('assets/img/bg/ab-shape-1-1.png') }}"></div>
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-md-6 col-xl-5 mb-30 mb-md-0">
                    <div class="title-area">
                        <span class="sec-subtitle2"><img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt="">Comment ça marche</span>
                        <h2 class="sec-title">Réserver, diffuser, être découvert</h2>
                    </div>
                    <div class="img-box1"><img src="{{ asset('assets/img/about/ab-1-1.jpg') }}" alt=""></div>
                    <a href="{{ route('booking.wizard') }}" class="vs-btn" data-ocd-choice>Commencer</a>
                </div>
                <div class="col-md-6">
                    <div class="media-wrap1">
                        @php
                            $layers = [
                                ['icon' => 'fas fa-calendar-check', 'tag' => 'Réserver', 'meta' => 'Disponible', 'title' => 'Calendrier en direct, paiement Mobile Money, zéro double réservation'],
                                ['icon' => 'fas fa-broadcast-tower', 'tag' => 'Diffuser', 'meta' => 'Régie du studio', 'title' => 'Bandeau produit, prix et téléphone pendant tout le live'],
                                ['icon' => 'fas fa-headset', 'tag' => 'Accompagner', 'meta' => 'À distance', 'title' => 'Une animatrice au studio porte votre live depuis Lomé'],
                                ['icon' => 'fas fa-play', 'tag' => 'Découvrir', 'meta' => 'Bientôt', 'title' => 'Vos replays en clips courts qui génèrent des contacts'],
                            ];
                        @endphp
                        @foreach ($layers as $layer)
                            <div class="media-style1">
                                <span class="play-btn"><i class="{{ $layer['icon'] }}"></i></span>
                                <div class="media-body">
                                    <div class="media-meta"><a href="{{ route('faq') }}">{{ $layer['tag'] }}</a> <a href="{{ route('faq') }}">{{ $layer['meta'] }}</a></div>
                                    <h3 class="media-title h4">{{ $layer['title'] }}</h3>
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
                @foreach (['Studio', 'Régie', 'Animatrice', 'Direct', 'Studio', 'Régie', 'Animatrice', 'Direct'] as $word)
                    <div class="hightlight-text">{{ $word }}<img src="{{ asset('assets/img/icon/icon.svg') }}" alt=""></div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Ce qui fait la différence (img-box3 + list-style2) --}}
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
                        <span class="sec-subtitle2"><img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt="">Ce qui fait la différence</span>
                        <h2 class="sec-title">Pensé pour que votre live ne rate pas</h2>
                    </div>
                    <div class="list-style2">
                        <ul class="list-unstyled">
                            <li>Checklist et rappels J-3, J-1, H-2</li>
                            <li>Test de connexion pour les lives à distance</li>
                            <li>Bandeau commercial pendant tout le direct</li>
                            <li>Mode secours si votre connexion coupe</li>
                        </ul>
                    </div>
                    <a href="{{ route('connection-test') }}" class="vs-btn style5">Tester ma connexion</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Appel à l'action (cta-bg-1-1) --}}
    <section class="space" data-bg-src="{{ asset('assets/img/bg/cta-bg-1-1.jpg') }}">
        <div class="container">
            <div class="row align-items-center justify-content-between text-center text-md-start">
                <div class="col-md-7 col-lg-6 mb-4 mb-md-0">
                    <div class="mb-2">@include('partials.logo', ['variant' => 'light'])</div>
                    <h2 class="mb-0 sec-title2 text-white">Prêt à passer en direct ?</h2>
                </div>
                <div class="col-md-auto">
                    <a href="{{ route('booking.wizard') }}" class="vs-btn style2" data-ocd-choice>Réserver mon live</a>
                </div>
            </div>
        </div>
    </section>
@endsection
