@extends('layouts.site')

@section('title', 'Servir')
@section('description', 'Servir à l’Église Baptiste SHALOM : accueil, louange, école du dimanche, jeunesse, diaconie, communication, intercession et logistique. Rejoignez une équipe.')

@section('content')
    @include('partials.page-header', ['title' => 'Servir', 'crumb' => 'Mettre ses dons en action'])

    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="row gx-60 align-items-center">
                <div class="col-lg-6 mb-30 mb-lg-0">
                    <div class="img-box2">
                        <div class="img-2"><img src="{{ asset('assets/img/podcast/ab-2-shape-1.png') }}" alt=""></div>
                        <div class="img-1"><img src="{{ asset('assets/img/about/ab-1-1.jpg') }}" alt="Serviteurs de l’Église Baptiste SHALOM" loading="lazy"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="title-area">
                        <span class="sec-subtitle2"><i class="fas fa-hands-helping me-2"></i>Servir Dieu et les autres</span>
                        <h2 class="sec-title">Il y a une place pour vous</h2>
                        <p class="sec-text">{{ $eglise['servir']['intro'] }}</p>
                    </div>
                    <a href="{{ route('contact') }}" class="vs-btn style5">Je souhaite servir</a>
                </div>
            </div>
        </div>
    </section>

    <section class="space" data-bg-src="{{ asset('assets/img/bg/price-bg-1-1.jpg') }}">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-hands-helping me-2"></i>Nos besoins</span>
                <h2 class="sec-title">Les équipes qui portent la vie de l’église</h2>
            </div>
            <div class="row g-4">
                @foreach ($eglise['servir']['besoins'] as $besoin)
                    <div class="col-sm-6 col-lg-3">
                        <div class="sh-ministere">
                            <span class="sh-ministere-icon"><i class="{{ $besoin['icon'] }}"></i></span>
                            <h3 class="h4">{{ $besoin['nom'] }}</h3>
                            <p class="mb-0">{{ $besoin['texte'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-route me-2"></i>Comment commencer ?</span>
                <h2 class="sec-title">Quatre étapes pour s’engager</h2>
            </div>
            <div class="row g-4">
                @foreach ($eglise['servir']['etapes'] as $etape)
                    <div class="col-md-6 col-lg-3">
                        <div class="sh-step">
                            <h3 class="h4">{{ $etape['titre'] }}</h3>
                            <p class="mb-0">{{ $etape['texte'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('contact') }}" class="vs-btn style2"><i class="fas fa-envelope me-1"></i>Parler à un responsable</a>
                <a href="https://wa.me/{{ $eglise['contact']['whatsapp'] }}?text={{ rawurlencode('Bonjour, je souhaite servir à l’Église Baptiste SHALOM.') }}" class="vs-btn style5 ms-2" target="_blank" rel="noopener"><i class="fab fa-whatsapp me-1"></i>WhatsApp</a>
            </div>
        </div>
    </section>
@endsection
