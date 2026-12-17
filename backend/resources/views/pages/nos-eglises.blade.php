@extends('layouts.site')

@section('title', 'Nos églises')
@section('description', 'Une famille, plusieurs adresses : retrouvez le temple de l’Église Baptiste SHALOM à Lomé, ses groupes de maison et les œuvres soutenues par l’Association AGAPE.')

@section('content')
    @include('partials.page-header', ['title' => 'Nos églises', 'crumb' => 'Une famille, plusieurs adresses'])

    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><i class="fas fa-map-marker-alt me-2"></i>Nos adresses</span>
                <h2 class="sec-title">Une famille, plusieurs adresses</h2>
                <p class="sec-text mx-auto" style="max-width:740px">{{ $eglise['nos_eglises']['intro'] }}</p>
            </div>
            <div class="row g-4">
                @foreach ($eglise['nos_eglises']['liste'] as $egliseLieu)
                    @php($wa = preg_replace('/\D+/', '', (string) ($egliseLieu['whatsapp'] ?? '')))
                    <div class="col-md-6 col-lg-4">
                        <div class="sh-eglise {{ ! empty($egliseLieu['principal']) ? 'is-main' : '' }}">
                            <span class="sh-eglise-type">{{ $egliseLieu['type'] }}</span>
                            <h3 class="h4">{{ $egliseLieu['nom'] }}</h3>
                            <ul class="sh-page-list mb-3">
                                <li><i class="fas fa-map-marker-alt"></i><span>{{ $egliseLieu['adresse'] }}<br><span class="sh-meta">{{ $egliseLieu['quartier'] }} · {{ $egliseLieu['ville'] }}</span></span></li>
                                <li><i class="fas fa-clock"></i><span>{{ $egliseLieu['cultes'] }}</span></li>
                                <li><i class="fas fa-user-tie"></i><span>{{ $egliseLieu['responsable'] }}</span></li>
                            </ul>
                            <div class="d-flex flex-wrap gap-2">
                                @if (! empty($egliseLieu['telephone']) && ! str_contains($egliseLieu['telephone'], '00 00'))
                                    <a href="tel:{{ preg_replace('/\s+/', '', $egliseLieu['telephone']) }}" class="vs-btn style5"><i class="fas fa-phone-alt me-1"></i>Appeler</a>
                                @endif
                                @if ($wa !== '' && ! str_contains((string) $egliseLieu['whatsapp'], '000000'))
                                    <a href="https://wa.me/{{ $wa }}" class="vs-btn style2" target="_blank" rel="noopener"><i class="fab fa-whatsapp me-1"></i>WhatsApp</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="space" data-bg-src="{{ asset('assets/img/bg/cta-bg-3-1.jpg') }}">
        <div class="container">
            <div class="row align-items-center justify-content-between text-center text-md-start">
                <div class="col-md-7 mb-4 mb-md-0">
                    <span class="sec-subtitle2"><i class="fas fa-home me-2"></i>Vous cherchez un groupe près de chez vous ?</span>
                    <h2 class="sec-title mb-2">Rejoignez une famille de maison</h2>
                    <p class="mb-0">Les groupes de maison se réunissent chaque semaine dans plusieurs quartiers de Lomé et en ligne.</p>
                </div>
                <div class="col-md-auto">
                    <a href="{{ route('groupes') }}" class="vs-btn style2">Voir les groupes de maison</a>
                </div>
            </div>
        </div>
    </section>
@endsection
