@extends('layouts.site')

@section('title', 'Actualités')
@section('description', 'Toutes les actualités et nouvelles de l’Église Baptiste SHALOM : annonces, événements, témoignages et vie de l’église.')

@section('content')
    @include('partials.page-header', ['title' => 'Actualités', 'crumb' => 'Les nouvelles de l’église'])

    <section class="space-top space-extra-bottom">
        <div class="container">
            @if ($actualites->isEmpty())
                <div class="sh-card text-center">
                    <span class="sh-ministere-icon mx-auto"><i class="fas fa-newspaper"></i></span>
                    <h2 class="h3">Les actualités arrivent bientôt</h2>
                    <p class="mb-0">Les nouvelles de l’église seront publiées ici prochainement. Revenez bientôt !</p>
                </div>
            @else
                <div class="title-area text-center">
                    <span class="sec-subtitle2"><i class="fas fa-newspaper me-2"></i>Actualités</span>
                    <h2 class="sec-title">Les nouvelles de l’Église Baptiste SHALOM</h2>
                    <p class="sec-text mx-auto" style="max-width:680px">Annonces, événements, témoignages et temps forts de la vie de l’église.</p>
                </div>

                @if ($featured)
                    @php($featuredUrl = route('actualites.show', $featured))
                    <article class="sh-actu sh-actu-featured mb-40">
                        <a class="sh-actu-img" href="{{ $featuredUrl }}" aria-label="{{ $featured->title }}">
                            <img src="{{ $featured->coverUrl() }}" alt="{{ $featured->title }}">
                            @if ($featured->category)
                                <span class="sh-actu-cat">{{ $featured->category }}</span>
                            @endif
                        </a>
                        <div class="sh-actu-body">
                            <p class="sh-actu-meta">
                                <i class="fas fa-calendar-alt me-1"></i><time datetime="{{ optional($featured->published_at)->toDateString() }}">{{ $featured->formattedDate() }}</time>
                                · {{ $featured->readingTime() }} min de lecture
                            </p>
                            <h2 class="h1 mb-3"><a class="text-inherit" href="{{ $featuredUrl }}">{{ $featured->title }}</a></h2>
                            @if ($featured->excerpt)
                                <p>{{ $featured->excerpt }}</p>
                            @endif
                            <a href="{{ $featuredUrl }}" class="vs-btn style5">Lire l’article</a>
                        </div>
                    </article>
                @endif

                @if ($actualites->count() > 1)
                    <div class="row g-4">
                        @foreach ($actualites->slice(1) as $actualite)
                            <div class="col-md-6 col-lg-4">
                                @include('partials.actu-card', ['actualite' => $actualite])
                            </div>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
