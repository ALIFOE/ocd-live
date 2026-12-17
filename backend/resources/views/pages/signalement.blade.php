@extends('layouts.site')

@section('title', 'Cellule de signalement des abus (C.S.A.)')
@section('description', 'La Cellule de Signalement des Abus (C.S.A.) de l’Église Baptiste SHALOM écoute avec confidentialité toute personne victime ou témoin d’abus.')

@php
    $csa = $eglise['signalement'];
    $mailOk = str_contains((string) $csa['contact_email'], '@');
    $waCsa = preg_replace('/\D+/', '', (string) $csa['contact_whatsapp']);
@endphp

@section('content')
    @include('partials.page-header', ['title' => 'La C.S.A.', 'crumb' => 'Cellule de signalement des abus'])

    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="row gx-60 align-items-center">
                <div class="col-lg-7 mb-30 mb-lg-0">
                    <div class="title-area">
                        <span class="sec-subtitle2"><i class="fas fa-user-shield me-2"></i>Protection & écoute</span>
                        <h2 class="sec-title">Signalons les abus, protégeons chacun</h2>
                        <p class="sec-text">{{ $csa['intro'] }}</p>
                    </div>
                    <div class="sh-csa-note">
                        <i class="fas fa-exclamation-triangle me-2"></i>{{ $csa['contact_note'] }}
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="sh-card">
                        <h3 class="h4 mb-3">Contacter la C.S.A. en confidentialité</h3>
                        <ul class="sh-page-list">
                            <li><i class="fas fa-envelope"></i>
                                <div><strong>E-mail confidentiel</strong><br>
                                    @if ($mailOk)
                                        <a href="mailto:{{ $csa['contact_email'] }}">{{ $csa['contact_email'] }}</a>
                                    @else
                                        <span class="sh-meta">{{ $csa['contact_email'] }}</span>
                                    @endif
                                </div>
                            </li>
                            <li><i class="fab fa-whatsapp"></i>
                                <div><strong>WhatsApp</strong><br>
                                    @if ($waCsa !== '' && ! str_contains((string) $csa['contact_whatsapp'], '000000'))
                                        <a href="https://wa.me/{{ $waCsa }}?text={{ rawurlencode('Signalement confidentiel à la C.S.A. de l’Église Baptiste SHALOM') }}" target="_blank" rel="noopener">Écrire à la C.S.A.</a>
                                    @else
                                        <span class="sh-meta">[Numéro WhatsApp de la C.S.A. à compléter]</span>
                                    @endif
                                </div>
                            </li>
                            <li><i class="fas fa-lock"></i><div><strong>Confidentialité</strong><br><span class="sh-meta">Votre signalement est traité avec discrétion et respect.</span></div></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="space" data-bg-src="{{ asset('assets/img/bg/price-bg-1-1.jpg') }}">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-ban me-2"></i>Ce que nous signalons</span>
                <h2 class="sec-title">Les formes d’abus prises en compte</h2>
            </div>
            <div class="row g-4">
                @foreach ($csa['categories'] as $categorie)
                    <div class="col-md-6 col-lg-4">
                        <div class="sh-ministere">
                            <span class="sh-ministere-icon"><i class="{{ $categorie['icon'] }}"></i></span>
                            <h3 class="h4">{{ $categorie['nom'] }}</h3>
                            <p class="mb-0">{{ $categorie['texte'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="row gx-60">
                <div class="col-lg-6 mb-40 mb-lg-0">
                    <div class="title-area">
                        <span class="sec-subtitle2"><i class="fas fa-scale-balanced me-2"></i>Nos principes</span>
                        <h2 class="sec-title">Comment la C.S.A. agit-elle ?</h2>
                    </div>
                    <div class="row g-4">
                        @foreach ($csa['principes'] as $principe)
                            <div class="col-sm-6">
                                <div class="sh-card">
                                    <span class="sh-ministere-icon"><i class="{{ $principe['icon'] }}"></i></span>
                                    <h3 class="h5">{{ $principe['nom'] }}</h3>
                                    <p class="mb-0">{{ $principe['texte'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="title-area">
                        <span class="sec-subtitle2"><i class="fas fa-list-ol me-2"></i>Notre démarche</span>
                        <h2 class="sec-title">Du signalement au suivi</h2>
                    </div>
                    <div class="row g-4 mb-4">
                        @foreach ($csa['processus'] as $etape)
                            <div class="col-sm-6">
                                <div class="sh-step">
                                    <h3 class="h5">{{ $etape['titre'] }}</h3>
                                    <p class="mb-0">{{ $etape['texte'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="sh-card">
                        <h3 class="h5 mb-3">Le rôle de la cellule</h3>
                        <ul class="sh-page-list">
                            @foreach ($csa['role'] as $role)
                                <li><i class="fas fa-check-circle"></i><span>{{ $role }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
