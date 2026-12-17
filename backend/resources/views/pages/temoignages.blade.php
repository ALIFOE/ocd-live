@extends('layouts.site')

@section('title', 'Témoignages')
@section('description', 'Témoignages de membres et amis de l’Église Baptiste SHALOM : la fidélité de Dieu dans les épreuves, la famille et la vie quotidienne.')

@section('content')
    @include('partials.page-header', ['title' => 'Témoignages', 'crumb' => 'Ce que Dieu a fait'])

    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-quote-left me-2"></i>Histoires de grâce</span>
                <h2 class="sec-title">Ce que Dieu a fait pour nous</h2>
                <p class="sec-text mx-auto" style="max-width:700px">{{ $eglise['temoignages']['intro'] }}</p>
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
        </div>
    </section>
@endsection
