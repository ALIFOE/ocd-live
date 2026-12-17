@extends('layouts.site')

@section('title', 'Événements & inscriptions')
@section('description', 'Agenda des événements de l’Église Baptiste SHALOM — veillées, séminaires, retraites et convention — et formules d’inscription en ligne ou sur place.')

@php
    $modes = ['distance' => 'En ligne', 'presentiel' => 'Sur place'];
    $active = request('mode') === 'presentiel' ? 'presentiel' : 'distance';
@endphp

@section('content')
    @include('partials.page-header', ['title' => 'Événements', 'crumb' => 'Agenda & inscriptions'])

    {{-- Agenda --}}
    <section class="space-top space-extra-bottom" id="evenements">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-calendar-check me-2"></i>Agenda</span>
                <h2 class="sec-title">Nos prochains rendez-vous</h2>
                <p class="sec-text mx-auto" style="max-width:680px">Veillées, séminaires, retraites et rencontres de la Convention Baptiste du Togo : toute l’église est invitée.</p>
            </div>
            <div class="row g-4">
                @foreach ($evenements as $event)
                    @php($d = \Carbon\CarbonImmutable::parse($event['date']))
                    <div class="col-lg-6">
                        <div class="sh-event">
                            <div class="sh-event-date">
                                <span class="day">{{ $d->format('d') }}</span>
                                <span class="month">{{ $d->translatedFormat('M') }}</span>
                            </div>
                            <div class="sh-event-body">
                                <h3 class="h4">{{ $event['titre'] }}</h3>
                                <p>{{ $event['resume'] }}</p>
                                <ul class="list-unstyled sh-meta mb-3">
                                    <li><i class="fas fa-clock me-1"></i>{{ $event['heure'] }}</li>
                                    <li><i class="fas fa-map-marker-alt me-1"></i>{{ $event['lieu'] }}</li>
                                    <li><i class="fas fa-ticket-alt me-1"></i>{{ $event['entree'] }}</li>
                                </ul>
                                <a href="{{ route('booking.wizard') }}" class="vs-btn style5">S’inscrire</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Formules d'inscription --}}
    <section class="space" id="formules" data-bg-src="{{ asset('assets/img/bg/price-bg-1-1.jpg') }}">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt="">Formules d’inscription<img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt=""></span>
                <h2 class="sec-title">Choisissez votre formule</h2>
                <p class="sec-text mx-auto" style="max-width:680px">Prix en FCFA. Les formules s’appliquent aux événements qui demandent une inscription.</p>
            </div>
            <div class="nav nav-tabs tabnav-style1" role="tablist">
                @foreach ($modes as $mode => $label)
                    <button class="nav-link {{ $mode === $active ? 'active' : '' }}" id="tab-{{ $mode }}" data-bs-toggle="tab" data-bs-target="#pane-{{ $mode }}" type="button" role="tab" aria-controls="pane-{{ $mode }}" aria-selected="{{ $mode === $active ? 'true' : 'false' }}">{{ $label }}</button>
                @endforeach
            </div>
            <div class="tab-content">
                @foreach ($modes as $mode => $label)
                    <div class="tab-pane fade {{ $mode === $active ? 'show active' : '' }}" id="pane-{{ $mode }}" role="tabpanel" aria-labelledby="tab-{{ $mode }}">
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
        </div>
    </section>

    {{-- Paiement + FAQ --}}
    <section class="space">
        <div class="container">
            <div class="row gx-60 align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <div class="title-area">
                        <span class="sec-subtitle2"><i class="fas fa-mobile-alt me-2"></i>Paiement</span>
                        <h2 class="sec-title">Simple, par Mobile Money</h2>
                    </div>
                    <div class="list-style2">
                        <ul class="list-unstyled">
                            <li>T-Money et Flooz acceptés</li>
                            <li>Place bloquée {{ $ocd['hold_minutes'] }} min pendant le paiement</li>
                            <li>Confirmation par l’équipe après vérification</li>
                            <li>Empêchement ? Contactez-nous pour un report</li>
                        </ul>
                    </div>
                    <a href="{{ route('booking.wizard') }}" class="vs-btn style5">M’inscrire à un événement</a>
                </div>
                <div class="col-lg-7">
                    @if (count($faq))
                        @include('partials.faq-accordion', ['items' => $faq, 'id' => 'faq-pricing'])
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
