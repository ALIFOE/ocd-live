{{-- Formulaire de connexion à l’administration : copie personnalisée de la boîte de auth/login (gabarit Audicast). --}}
<div class="vs-checkout-wrapper space">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-9">
                <div class="ocd-box">
                    <div class="title-area mb-4">
                        <span class="sec-subtitle2"><img class="icon" src="{{ asset('assets/img/icon/microphone.svg') }}" alt="">Église Baptiste SHALOM · Association AGAPE</span>
                        <h2 class="sec-title h3 mb-2">Connectez-vous à l’administration</h2>
                        <p class="mb-0">Inscriptions, paiements, formules et événements de l’église.</p>
                    </div>

                    <form wire:submit="authenticate" class="ocd-form">
                        <div class="form-group">
                            <label for="email">E-mail</label>
                            <input type="email" id="email" wire:model="data.email" class="form-control @error('data.email') is-invalid @enderror" required autofocus autocomplete="email" inputmode="email">
                            @error('data.email')<div class="ocd-field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label for="password">Mot de passe</label>
                            <input type="password" id="password" wire:model="data.password" class="form-control @error('data.password') is-invalid @enderror" required autocomplete="current-password">
                            @error('data.password')<div class="ocd-field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="custom-checkbox form-group">
                            <input type="checkbox" id="remember" wire:model="data.remember">
                            <label for="remember">Se souvenir de moi</label>
                        </div>

                        <button type="submit" class="vs-btn style2" wire:loading.attr="disabled">
                            <span wire:loading.remove>Me connecter <i class="far fa-arrow-right ms-1"></i></span>
                            <span wire:loading><i class="fas fa-circle-notch fa-spin me-1"></i> Connexion…</span>
                        </button>
                    </form>

                    <p class="ocd-note mb-0"><a href="{{ route('home') }}" class="ocd-link">Retour au site</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
