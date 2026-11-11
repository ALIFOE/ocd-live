@extends('layouts.site')

@section('title', 'Contact')

@php($tel = preg_replace('/\s+/', '', $ocd['contact']['phone']))

@section('content')
    @include('partials.page-header', ['title' => 'Contact'])

    <div class="space">
        <div class="container">
            <div class="map-v1">
                <iframe src="https://maps.google.com/maps?q={{ rawurlencode($ocd['contact']['address']) }}&z=13&output=embed" width="600" height="450" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Plan d’accès au studio"></iframe>
            </div>
        </div>
    </div>

    <section class="space-bottom">
        <div class="container">
            <div class="row gx-50 flex-row-reverse">
                <div class="col-lg-5 col-xl-4 text-center text-lg-start mb-3 mb-lg-0">
                    <p class="sec-subtitle3">Une question ?</p>
                    <h2 class="mb-4 sec-title">Parlons de votre live</h2>
                    <div class="row">
                        <div class="col-lg-12 col-md-6">
                            <div class="media-style3">
                                <div class="media-icon"><i class="fab fa-whatsapp"></i></div>
                                <div class="media-body">
                                    <h4 class="media-title h5">WhatsApp</h4>
                                    <p class="media-text"><a href="https://wa.me/{{ $ocd['contact']['whatsapp'] }}" class="text-inherit" target="_blank" rel="noopener" data-event="cta_whatsapp">Écrire maintenant</a></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-6">
                            <div class="media-style3">
                                <div class="media-icon"><img src="{{ asset('assets/img/icon/call-1-1.svg') }}" alt=""></div>
                                <div class="media-body">
                                    <h4 class="media-title h5">Téléphone</h4>
                                    <p class="media-text"><a href="tel:{{ $tel }}" class="text-inherit" data-event="cta_call">{{ $ocd['contact']['phone'] }}</a></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-6">
                            <div class="media-style3">
                                <div class="media-icon"><img src="{{ asset('assets/img/icon/message-1-1.svg') }}" alt=""></div>
                                <div class="media-body">
                                    <h4 class="media-title h5">E-mail</h4>
                                    <p class="media-text"><a href="mailto:{{ $ocd['contact']['email'] }}" class="text-inherit">{{ $ocd['contact']['email'] }}</a></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-6">
                            <div class="media-style3">
                                <div class="media-icon"><img src="{{ asset('assets/img/icon/map-1-1.svg') }}" alt=""></div>
                                <div class="media-body">
                                    <h4 class="media-title h5">Studio</h4>
                                    <p class="media-text">{{ $ocd['contact']['address'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 col-xl-8 text-center text-lg-start">
                    <form action="{{ route('contact.store') }}" method="POST" class="form-style2" novalidate>
                        @csrf
                        <h2 class="form-title h1">Écrivez-nous</h2>
                        <div class="ocd-hp" aria-hidden="true">
                            <label for="website">Site web</label>
                            <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <input type="text" name="name" id="name" placeholder="Nom *" value="{{ old('name') }}" required autocomplete="name" class="@error('name') is-invalid @enderror">
                                @error('name')<div class="ocd-field-error text-start">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <input type="tel" name="phone" id="phone" placeholder="Téléphone / WhatsApp" value="{{ old('phone') }}" autocomplete="tel" class="@error('phone') is-invalid @enderror">
                                @error('phone')<div class="ocd-field-error text-start">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <input type="email" name="email" id="email" placeholder="E-mail" value="{{ old('email') }}" autocomplete="email" class="@error('email') is-invalid @enderror">
                                @error('email')<div class="ocd-field-error text-start">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <input type="text" name="subject" id="subject" placeholder="Sujet" value="{{ old('subject') }}">
                            </div>
                            <div class="col-12 form-group">
                                <textarea name="message" id="message" placeholder="Message *" required class="@error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                                @error('message')<div class="ocd-field-error text-start">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <button class="vs-btn style5" type="submit">Envoyer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
