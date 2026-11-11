{{-- Accordéon du thème (accordion-style1). $items : list<array{q: string, a: string}>, $id : identifiant unique --}}
<div class="accordion accordion-style1" id="{{ $id }}">
    @foreach ($items as $i => $item)
        <div class="accordion-item">
            <div class="accordion-header" id="{{ $id }}-h{{ $i }}">
                <button class="accordion-button {{ $i === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse"
                        data-bs-target="#{{ $id }}-c{{ $i }}" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="{{ $id }}-c{{ $i }}">
                    {{ $item['q'] }} <i class="arrow"></i>
                </button>
            </div>
            <div id="{{ $id }}-c{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" aria-labelledby="{{ $id }}-h{{ $i }}" data-bs-parent="#{{ $id }}">
                <div class="accordion-body"><p>{{ $item['a'] }}</p></div>
            </div>
        </div>
    @endforeach
</div>
