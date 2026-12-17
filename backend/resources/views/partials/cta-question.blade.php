{{-- Section « question » : le message part directement sur WhatsApp. --}}
<section class="space" data-bg-src="{{ asset('assets/img/bg/newsletter-bg-1-1.jpg') }}">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-auto text-center text-lg-start">
                <span class="sec-subtitle"><img src="{{ asset('assets/img/icon/microphone-white.svg') }}" alt="" class="icon">Nous sommes là pour vous</span>
                <h2 class="text-white mb-4 mb-lg-0 h1">Une question, une demande de prière ?</h2>
            </div>
            <div class="col-lg">
                <form action="https://wa.me/{{ $eglise['contact']['whatsapp'] }}" method="GET" class="form-style1 ocd-wa-form" data-number="{{ $eglise['contact']['whatsapp'] }}" target="_blank">
                    <div class="form-group">
                        <input type="text" name="question" placeholder="Écrivez votre message ici…" aria-label="Votre message" maxlength="500">
                        <button class="vs-btn style3" type="submit"><i class="fab fa-whatsapp me-1"></i> Envoyer sur WhatsApp</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
