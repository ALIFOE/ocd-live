@extends('layouts.site')

@section('title', 'Tarifs et formules')
@section('description', 'Les formules OCD Live : séance unique de 1 h 30 à 15 000 FCFA, packs de plusieurs séances, pack annonce, pack mensuel. Paiement T-Money et Flooz.')

@php
    $modes = ['distance' => 'À distance', 'presentiel' => 'En présentiel'];
    $active = request('mode') === 'presentiel' ? 'presentiel' : 'distance';
@endphp

@section('content')
    @include('partials.page-header', ['title' => 'Tarifs', 'crumb' => 'Tarifs et formules'])

    <section class="space-top space-extra-bottom" data-bg-src="{{ asset('assets/img/bg/price-bg-1-1.jpg') }}">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt="">Prix en FCFA, toutes taxes comprises<img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt=""></span>
                <h2 class="sec-title">Une formule pour chaque rythme</h2>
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

    <section class="space">
        <div class="container">
            <div class="row gx-60 align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <div class="title-area">
                        <span class="sec-subtitle2"><img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt="">Paiement</span>
                        <h2 class="sec-title">Simple, en Mobile Money</h2>
                    </div>
                    <div class="list-style2">
                        <ul class="list-unstyled">
                            <li>T-Money et Flooz acceptés</li>
                            <li>Créneau bloqué {{ $ocd['hold_minutes'] }} min pendant le paiement</li>
                            <li>Packs crédités sur votre espace</li>
                            <li>Refus ou annulation : séance recréditée</li>
                        </ul>
                    </div>
                    <a href="{{ route('booking.wizard') }}" class="vs-btn style5" data-ocd-choice>Réserver mon live</a>
                </div>
                <div class="col-lg-7">
                    @include('partials.faq-accordion', ['items' => $faq, 'id' => 'faq-pricing'])
                </div>
            </div>
        </div>
    </section>
@endsection
