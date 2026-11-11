{{-- Les deux propositions à l'ouverture du site : cartes photo « podcast-style4 layout2 » du thème. --}}
@php
    $choices = [
        ['mode' => 'distance', 'title' => 'À distance', 'tag' => 'Depuis chez vous', 'icon' => 'fas fa-mobile-alt', 'meta' => 'Votre téléphone', 'image' => 'assets/img/podcast/podcast-5-2.jpg'],
        ['mode' => 'presentiel', 'title' => 'En présentiel', 'tag' => 'Au studio, à Lomé', 'icon' => 'fas fa-video', 'meta' => 'Régie et caméras', 'image' => 'assets/img/podcast/podcast-5-4.jpg'],
    ];
@endphp
<div class="ocd-choice" id="ocd-choice" role="dialog" aria-modal="true" aria-labelledby="ocd-choice-title" aria-hidden="true">
    <button class="ocd-choice-close" data-ocd-close aria-label="Fermer"><i class="fal fa-times"></i></button>
    <div class="ocd-choice-inner">
        <div class="container">
            <div class="title-area text-center">
                <span class="sec-subtitle2"><img class="icon" src="{{ asset('assets/img/icon/microphone-white.svg') }}" alt="">Votre live de 1 h 30</span>
                <h2 class="sec-title text-white" id="ocd-choice-title">Comment voulez-vous faire votre live ?</h2>
            </div>
            <div class="row justify-content-center gx-3">
                @foreach ($choices as $choice)
                    @php($url = route('booking.wizard', ['mode' => $choice['mode']]))
                    <div class="col-md-6 col-xl-5">
                        <div class="podcast-style4 layout2 ocd-choice-card" data-mode="{{ $choice['mode'] }}">
                            <div class="podcast-img">
                                <a href="{{ $url }}" data-mode="{{ $choice['mode'] }}"><img src="{{ asset($choice['image']) }}" alt="Live {{ mb_strtolower($choice['title']) }}"></a>
                            </div>
                            <div class="podcast-content">
                                <a href="{{ $url }}" class="podcast-episode" data-mode="{{ $choice['mode'] }}">{{ $choice['tag'] }}</a>
                                <div class="podcast-meta">
                                    <a href="{{ $url }}" data-mode="{{ $choice['mode'] }}"><i class="{{ $choice['icon'] }}"></i>{{ $choice['meta'] }}</a>
                                    <a href="{{ $url }}" data-mode="{{ $choice['mode'] }}"><i class="fas fa-clock"></i> 1 h 30</a>
                                </div>
                                <h3 class="podcast-title"><a href="{{ $url }}" class="text-inherit" data-mode="{{ $choice['mode'] }}">{{ $choice['title'] }}</a></h3>
                                <div class="podcast-bottom">
                                    <a href="{{ $url }}" class="vs-btn" data-mode="{{ $choice['mode'] }}">Choisir</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center">
                <button type="button" class="ocd-choice-skip" data-ocd-close>Je découvre d’abord le site</button>
            </div>
        </div>
    </div>
</div>
