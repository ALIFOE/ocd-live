@extends('layouts.site')

@section('title', 'Groupes de maison')
@section('description', 'Les groupes de maison et cellules de prière de l’Église Baptiste SHALOM : une famille de proximité pour prier, partager la Parole et s’encourager.')

@section('content')
    @include('partials.page-header', ['title' => 'Groupes de maison', 'crumb' => 'Une famille de proximité'])

    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="row gx-60 align-items-center">
                <div class="col-lg-6 mb-30 mb-lg-0">
                    <div class="img-box2">
                        <div class="img-2"><img src="{{ asset('assets/img/podcast/ab-2-shape-1.png') }}" alt=""></div>
                        <div class="img-1"><img src="{{ asset('assets/img/about/ab-2-1.jpg') }}" alt="Groupe de maison de l’Église Baptiste SHALOM" loading="lazy"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="title-area">
                        <span class="sec-subtitle2"><i class="fas fa-home me-2"></i>Familles de maison</span>
                        <h2 class="sec-title">Une grande famille, des maisons de paix</h2>
                        <p class="sec-text">{{ $eglise['groupes']['intro'] }}</p>
                    </div>
                    <blockquote class="sh-quote">{{ $eglise['groupes']['vision'] }}<cite>{{ $eglise['groupes']['vision_ref'] }}</cite></blockquote>
                    <a href="{{ route('contact') }}" class="vs-btn style5">Rejoindre un groupe</a>
                </div>
            </div>
        </div>
    </section>

    <section class="space" data-bg-src="{{ asset('assets/img/bg/price-bg-1-1.jpg') }}">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-users me-2"></i>Nos groupes</span>
                <h2 class="sec-title">Trouvez le groupe qui vous convient</h2>
            </div>
            <div class="row g-4">
                @foreach ($eglise['groupes']['formules'] as $formule)
                    <div class="col-md-6 col-lg-3">
                        <div class="sh-ministere">
                            <span class="sh-ministere-icon"><i class="{{ $formule['icon'] }}"></i></span>
                            <p class="sh-meta mb-1">{{ $formule['public'] }}</p>
                            <h3 class="h4">{{ $formule['nom'] }}</h3>
                            <p class="mb-0">{{ $formule['texte'] }}</p>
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
                        <span class="sec-subtitle2"><i class="fas fa-clock me-2"></i>Déroulement</span>
                        <h2 class="sec-title">Comment se passe une rencontre ?</h2>
                    </div>
                    <div class="sh-card">
                        <ul class="sh-page-list">
                            @foreach ($eglise['groupes']['fonctionnement'] as $etape)
                                <li><i class="fas fa-check-circle"></i><span>{{ $etape }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="title-area">
                        <span class="sec-subtitle2"><i class="fas fa-hands-helping me-2"></i>Comment rejoindre ?</span>
                        <h2 class="sec-title">Trois pas simples</h2>
                    </div>
                    <div class="sh-card mb-3">
                        <ul class="sh-page-list">
                            @foreach ($eglise['groupes']['rejoindre'] as $pas)
                                <li><i class="fas fa-arrow-circle-right"></i><div><strong>{{ $pas['titre'] }}</strong><br><span class="sh-meta">{{ $pas['texte'] }}</span></div></li>
                            @endforeach
                        </ul>
                    </div>
                    <p class="sh-meta mb-3"><i class="fas fa-user me-1"></i>Coordinateur : {{ $eglise['groupes']['coordinateur'] }}</p>
                    <a href="https://wa.me/{{ $eglise['contact']['whatsapp'] }}?text={{ rawurlencode('Bonjour, je souhaite rejoindre un groupe de maison de l’Église Baptiste SHALOM.') }}" class="vs-btn style2" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i>Écrire sur WhatsApp</a>
                </div>
            </div>
        </div>
    </section>
@endsection
