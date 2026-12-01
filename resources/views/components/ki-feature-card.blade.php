@props([
    'index' => null,
    'title',
    'href' => null,
    'linkText' => null,
    'items' => [],
])

<{{ $href ? 'a' : 'article' }}
    @if($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => 'ki-info-card']) }}
>
    <div class="ki-info-card-head">
        @if($index)
            <span class="ki-info-card-index">{{ $index }}</span>
        @endif
        <h3 class="ki-info-card-title">{{ $title }}</h3>
    </div>
    @if(!$slot->isEmpty())
        <p class="ki-info-card-body">{{ $slot }}</p>
    @endif
    @if(!empty($items))
        <ul class="ki-info-card-list">
            @foreach($items as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
    @endif
    {{ $footer ?? '' }}
</{{ $href ? 'a' : 'article' }}>
