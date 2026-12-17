@extends('layouts.site')

@section('title', 'Page introuvable')
@section('hide_cta', true)

@section('content')
    @include('partials.page-header', ['title' => 'Erreur 404'])

    <section class="vs-error-wrapper space">
        <div class="container">
            <div class="error-content">
                <div class="error-img"><img src="{{ asset('assets/img/error-bg-1-1.svg') }}" alt=""></div>
                <h2 class="error-title">Page introuvable</h2>
                <p class="error-text">Cette page n’existe pas. Pour une inscription, utilisez le lien reçu par e-mail ou WhatsApp.</p>
                <a href="{{ route('home') }}" class="vs-btn">Retour à l’accueil</a>
                <a href="{{ route('login') }}" class="vs-btn style2">Mon espace</a>
            </div>
        </div>
    </section>
@endsection
