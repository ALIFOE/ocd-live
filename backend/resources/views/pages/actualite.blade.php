@extends('layouts.site')

@section('title', $actualite->title)
@section('description', $actualite->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($actualite->body), 155))

@section('content')
    @include('partials.page-header', ['title' => 'Actualité', 'crumb' => $actualite->category ?: 'Actualités'])

    <article class="space-top space-extra-bottom">
        <div class="container">
            <div class="ocd-prose">
                <p class="sh-actu-meta mb-2">
                    @if ($actualite->category)
                        <span class="sh-badge-soft">{{ $actualite->category }}</span>
                    @endif
                    <i class="fas fa-calendar-alt ms-2 me-1"></i><time datetime="{{ optional($actualite->published_at)->toDateString() }}">{{ $actualite->formattedDate() }}</time>
                    · {{ $actualite->readingTime() }} min de lecture
                </p>
                <h1 class="mb-4">{{ $actualite->title }}</h1>

                <div class="sh-actu-cover mb-4">
                    <img src="{{ $actualite->coverUrl() }}" alt="{{ $actualite->title }}">
                </div>

                @if ($actualite->excerpt)
                    <p class="sh-lead">{{ $actualite->excerpt }}</p>
                @endif

                <div class="sh-prose">
                    {!! $actualite->bodyHtml() !!}
                </div>

                <div class="sh-article-footer mt-5">
                    <a href="{{ route('actualites.index') }}" class="vs-btn style5"><i class="fas fa-arrow-left me-1"></i>Toutes les actualités</a>
                    <a href="https://wa.me/?text={{ rawurlencode($actualite->title.' — '.route('actualites.show', $actualite)) }}" class="vs-btn style2" target="_blank" rel="noopener"><i class="fab fa-whatsapp me-1"></i>Partager sur WhatsApp</a>
                </div>
            </div>
        </div>
    </article>

    @if ($autres->isNotEmpty())
        <section class="space" data-bg-src="{{ asset('assets/img/bg/price-bg-1-1.jpg') }}">
            <div class="container">
                <div class="title-area text-center">
                    <span class="sec-subtitle2"><i class="fas fa-newspaper me-2"></i>À lire aussi</span>
                    <h2 class="sec-title">Autres actualités</h2>
                </div>
                <div class="row g-4">
                    @foreach ($autres as $autre)
                        <div class="col-md-6 col-lg-4">
                            @include('partials.actu-card', ['actualite' => $autre])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
