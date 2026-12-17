@extends('layouts.site')

@section('title', 'Questions fréquentes')
@section('description', 'Horaires des cultes, première visite, baptême, demandes de prière, dons : les réponses aux questions les plus fréquentes sur l’Église Baptiste SHALOM.')

@section('content')
    @include('partials.page-header', ['title' => 'FAQ', 'crumb' => 'Questions fréquentes'])

    <section class="space">
        <div class="container">
            <div class="row gx-60">
                <div class="col-lg-5 col-xl-5 d-none d-lg-block">
                    <div class="img-box3 mb-30">
                        @foreach (range(1, 6) as $n)
                            <div class="img-{{ $n }}"><img src="{{ asset('assets/img/about/ab-3-'.$n.'.png') }}" alt="" loading="lazy"></div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-7 col-xl-7">
                    <div class="title-area">
                        <span class="sec-subtitle"><i class="fas fa-question-circle me-2"></i>Une question ?</span>
                        <h2 class="sec-title">Les réponses en un clic</h2>
                    </div>
                    <div class="nav nav-tabs tabnav-style1 justify-content-start" role="tablist">
                        @foreach ($groups as $group)
                            <button class="nav-link {{ $loop->first ? 'active' : '' }}" id="tab-{{ $group['key'] }}" data-bs-toggle="tab" data-bs-target="#pane-{{ $group['key'] }}" type="button" role="tab" aria-controls="pane-{{ $group['key'] }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $group['label'] }}</button>
                        @endforeach
                    </div>
                    <div class="tab-content">
                        @foreach ($groups as $group)
                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="pane-{{ $group['key'] }}" role="tabpanel" aria-labelledby="tab-{{ $group['key'] }}">
                                @include('partials.faq-accordion', ['items' => $group['items'], 'id' => 'faq-'.$group['key']])
                            </div>
                        @endforeach
                    </div>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="https://wa.me/{{ $eglise['contact']['whatsapp'] }}" class="vs-btn style2" target="_blank" rel="noopener" data-event="cta_whatsapp"><i class="fab fa-whatsapp me-1"></i> WhatsApp</a>
                        <a href="tel:{{ preg_replace('/\s+/', '', $eglise['contact']['telephone']) }}" class="vs-btn" data-event="cta_call"><i class="fas fa-phone-alt me-1"></i> Appeler</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
