@php($actuUrl = route('actualites.show', $actualite))
<article class="sh-actu">
    <a class="sh-actu-img" href="{{ $actuUrl }}" aria-label="{{ $actualite->title }}">
        <img src="{{ $actualite->coverUrl() }}" alt="{{ $actualite->title }}" loading="lazy">
        @if ($actualite->category)
            <span class="sh-actu-cat">{{ $actualite->category }}</span>
        @endif
    </a>
    <div class="sh-actu-body">
        <p class="sh-actu-meta">
            <i class="fas fa-calendar-alt me-1"></i><time datetime="{{ optional($actualite->published_at)->toDateString() }}">{{ $actualite->formattedDate() }}</time>
            · {{ $actualite->readingTime() }} min de lecture
        </p>
        <h3><a class="text-inherit" href="{{ $actuUrl }}">{{ $actualite->title }}</a></h3>
        @if ($actualite->excerpt)
            <p>{{ $actualite->excerpt }}</p>
        @endif
        <a href="{{ $actuUrl }}" class="sh-actu-more">Lire la suite <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
</article>
