@extends('layouts.site')

@section('title', 'Faire un don')
@section('description', 'Soutenez la mission de l’Église Baptiste SHALOM et de l’Association AGAPE : T-Money, Flooz, offrandes au temple ou virement bancaire.')

@section('content')
    @include('partials.page-header', ['title' => 'Faire un don', 'crumb' => 'Soutenir l’œuvre'])

    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="row gx-60 align-items-center">
                <div class="col-lg-6 mb-30 mb-lg-0">
                    <div class="title-area mb-0">
                        <span class="sec-subtitle2"><i class="fas fa-hand-holding-heart me-2"></i>Générosité</span>
                        <h2 class="sec-title">Donner, c’est participer à ce que Dieu fait</h2>
                        <p class="sec-text">{{ $eglise['dons']['intro'] }}</p>
                        <blockquote class="sh-quote">« {{ $eglise['dons']['verset']['texte'] }} »<cite>{{ $eglise['dons']['verset']['reference'] }}</cite></blockquote>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="sh-card">
                        <h3 class="h4 mb-3">Vos dons soutiennent</h3>
                        <ul class="sh-page-list">
                            @foreach ($eglise['dons']['affectations'] as $affectation)
                                <li><i class="fas fa-check-circle"></i><span>{{ $affectation }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="space" data-bg-src="{{ asset('assets/img/bg/price-bg-1-1.jpg') }}" id="moyens">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-mobile-alt me-2"></i>Comment donner</span>
                <h2 class="sec-title">Nos moyens de don</h2>
            </div>
            <div class="row g-4">
                @foreach ($eglise['dons']['moyens'] as $moyen)
                    <div class="col-md-6 col-xl-3">
                        <div class="sh-horaire">
                            <span class="sh-horaire-icon"><i class="{{ $moyen['icon'] }}"></i></span>
                            <p class="sh-horaire-day">{{ $moyen['nom'] }}</p>
                            <h3 class="h5 mb-2">{{ $moyen['details'] }}</h3>
                            <p class="mb-0"><i class="fas fa-user me-1"></i>{{ $moyen['titulaire'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <p class="sec-text mx-auto" style="max-width:640px">Après votre don par Mobile Money, envoyez-nous la référence de la transaction sur WhatsApp pour recevoir une confirmation.</p>
                <a href="https://wa.me/{{ $eglise['contact']['whatsapp'] }}?text={{ rawurlencode('Bonjour, je viens d’effectuer un don à l’Église Baptiste SHALOM. Voici la référence : ') }}" class="vs-btn style2" target="_blank" rel="noopener" data-event="cta_whatsapp"><i class="fab fa-whatsapp"></i>Envoyer la référence</a>
                <a href="{{ route('contact') }}" class="vs-btn style5 ms-2">Nous contacter</a>
            </div>
        </div>
    </section>

    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <span class="sec-subtitle2"><i class="fas fa-shield-alt me-2"></i>Transparence</span>
                    <h2 class="sec-title">Une gestion au service de l’Évangile</h2>
                    <p class="sec-text">Les dons sont reçus par le trésorier de l’Association AGAPE et présentés chaque année à l’assemblée générale de l’église. Pour toute question sur l’utilisation des fonds ou recevoir un reçu, écrivez-nous.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
