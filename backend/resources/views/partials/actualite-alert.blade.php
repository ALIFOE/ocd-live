{{-- Bandeau « À la une » : dernière actualité marquée « À la une » dans l'administration. --}}
@php
    try {
        $alerte = \App\Models\Actualite::query()->published()->featured()->latest('published_at')->first();
    } catch (\Throwable $e) {
        $alerte = null;
    }
@endphp
@if ($alerte)
    <div class="sh-alert-bar" role="region" aria-label="À la une">
        <div class="container d-flex flex-wrap align-items-center justify-content-center justify-content-md-between gap-2">
            <p class="mb-0">
                <span class="sh-alert-tag">À la une</span>
                <strong>{{ $alerte->title }}</strong>
            </p>
            <a href="{{ route('actualites.show', $alerte) }}" class="sh-alert-link">Lire la suite <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
    </div>
@endif
