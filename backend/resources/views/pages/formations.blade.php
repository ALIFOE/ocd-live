@extends('layouts.site')

@section('title', 'Nos formations')
@section('description', 'Formations chrétiennes de l’Église Baptiste SHALOM : parcours des fondements, école biblique, préparation au baptême, école de la prière et formation des responsables.')

@section('content')
    @include('partials.page-header', ['title' => 'Nos formations', 'crumb' => 'Grandir dans la foi'])

    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-user-graduate me-2"></i>Parcours de croissance</span>
                <h2 class="sec-title">Faire de vous de véritables disciples de Christ</h2>
                <p class="sec-text mx-auto" style="max-width:740px">{{ $eglise['formations']['intro'] }}</p>
            </div>
            <div class="row g-4">
                @foreach ($eglise['formations']['parcours'] as $parcours)
                    <div class="col-md-6 col-lg-4">
                        <div class="sh-ministere">
                            <span class="sh-ministere-icon"><i class="{{ $parcours['icon'] }}"></i></span>
                            <p class="sh-meta mb-1">{{ $parcours['public'] }} · {{ $parcours['duree'] }}</p>
                            <h3 class="h4">{{ $parcours['nom'] }}</h3>
                            <p class="mb-0">{{ $parcours['texte'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="space" data-bg-src="{{ asset('assets/img/bg/price-bg-1-1.jpg') }}">
        <div class="container">
            <div class="row gx-60 align-items-center">
                <div class="col-lg-5 mb-30 mb-lg-0">
                    <div class="title-area mb-3">
                        <span class="sec-subtitle2"><i class="fas fa-info-circle me-2"></i>Informations pratiques</span>
                        <h2 class="sec-title">Comment participer ?</h2>
                    </div>
                    <a href="{{ route('contact') }}" class="vs-btn style5">Demander une inscription</a>
                </div>
                <div class="col-lg-7">
                    <div class="sh-card">
                        <ul class="sh-page-list">
                            @foreach ($eglise['formations']['informations'] as $info)
                                <li><i class="fas fa-check-circle"></i><span>{{ $info }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
