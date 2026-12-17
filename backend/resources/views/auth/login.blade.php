@extends('layouts.site')

@section('title', 'Connexion')
@section('hide_cta', true)

@section('content')
    @include('partials.page-header', ['title' => 'Mon espace', 'crumb' => 'Connexion'])

    <div class="vs-checkout-wrapper space">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-9">
                    <div class="ocd-box">
                        <div class="title-area mb-4">
                            <span class="sec-subtitle2"><img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt="">Sans mot de passe</span>
                            @if (! $email)
                                <h2 class="sec-title h3 mb-2">Recevez un code par e-mail</h2>
                                <p class="mb-0">Utilisez l’e-mail indiqué lors de votre inscription.</p>
                            @else
                                <h2 class="sec-title h3 mb-2">Saisissez votre code</h2>
                                <p class="mb-0">Envoyé à <strong>{{ $email }}</strong> · valable 10 minutes.</p>
                            @endif
                        </div>

                        @if (! $email)
                            <form method="POST" action="{{ route('login.code') }}" class="ocd-form">
                                @csrf
                                <div class="form-group">
                                    <label for="email">E-mail</label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus autocomplete="email" inputmode="email">
                                    @error('email')<div class="ocd-field-error">{{ $message }}</div>@enderror
                                </div>
                                <button type="submit" class="vs-btn style2">Recevoir mon code <i class="far fa-arrow-right ms-1"></i></button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('login.verify') }}" class="ocd-form">
                                @csrf
                                <div class="form-group">
                                    <label for="code">Code à 6 chiffres</label>
                                    <input type="text" id="code" name="code" class="form-control text-center fs-4 @error('code') is-invalid @enderror" required autofocus inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}">
                                    @error('code')<div class="ocd-field-error">{{ $message }}</div>@enderror
                                </div>
                                <button type="submit" class="vs-btn style2">Me connecter <i class="far fa-arrow-right ms-1"></i></button>
                            </form>
                            <form method="POST" action="{{ route('login.code') }}" class="mt-3">
                                @csrf
                                <input type="hidden" name="email" value="{{ $email }}">
                                <button type="submit" class="ocd-link">Renvoyer un code</button>
                            </form>
                        @endif
                        <p class="ocd-note mb-0">Pas encore de compte ? Il est créé à votre première inscription.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
