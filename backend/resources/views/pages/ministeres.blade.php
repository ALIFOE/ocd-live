@extends('layouts.site')

@section('title', 'Nos ministères')
@section('description', 'Découvrez les ministères de l’Église Baptiste SHALOM : école du dimanche, jeunesse, louange, femmes, hommes, diaconie, accueil et soins pastoraux.')

@section('content')
    @include('partials.page-header', ['title' => 'Nos ministères', 'crumb' => 'Un centre de communion'])

    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-users me-2"></i>Nos services</span>
                <h2 class="sec-title">Chacun a sa place, chacun a un service</h2>
                <p class="sec-text mx-auto" style="max-width:720px">À l’Église Baptiste SHALOM, chaque génération et chaque membre est accompagné pour grandir dans la foi et servir avec ses dons. Découvrez nos ministères et trouvez celui qui vous correspond.</p>
            </div>
            <div class="row g-4">
                @foreach ($eglise['ministeres'] as $min)
                    <div class="col-md-6 col-lg-4">
                        <div class="sh-ministere">
                            <span class="sh-ministere-icon"><i class="{{ $min['icon'] }}"></i></span>
                            <p class="sh-meta mb-1">{{ $min['public'] }}</p>
                            <h3><a class="text-inherit" href="{{ route('ministere.show', $min['slug']) }}">{{ $min['nom'] }}</a></h3>
                            <p>{{ $min['texte'] }}</p>
                            <p class="sh-meta mb-3"><i class="fas fa-user me-1"></i>{{ $min['responsable'] }}</p>
                            <a href="{{ route('ministere.show', $min['slug']) }}" class="sh-actu-more">Découvrir le ministère <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="space" data-bg-src="{{ asset('assets/img/bg/cta-bg-3-1.jpg') }}">
        <div class="container">
            <div class="row align-items-center justify-content-between text-center text-md-start">
                <div class="col-md-7 col-lg-7 mb-4 mb-md-0">
                    <span class="sec-subtitle2"><i class="fas fa-hands-helping me-2"></i>Mettre ses dons en action</span>
                    <h2 class="sec-title mb-2">Dieu vous a donné des dons : venez les mettre au service</h2>
                    <p class="mb-0">Que ce soit dans l’accueil, la louange, les enfants, la jeunesse ou la diaconie, il y a une place pour vous.</p>
                </div>
                <div class="col-md-auto">
                    <a href="{{ route('servir') }}" class="vs-btn style2">Je veux servir</a>
                </div>
            </div>
        </div>
    </section>
@endsection
