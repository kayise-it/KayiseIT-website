@props([
    'caseStudy',
])

@php
    $href = route('case-studies.show', $caseStudy->slug);
    $image = $caseStudy->coverImageUrl();
    $headline = $caseStudy->publicHeadline();
    $client = trim((string) $caseStudy->client_name);
    $meta = $caseStudy->typeLabel();
    $result = $caseStudy->primaryResult();
@endphp

<a
    href="{{ $href }}"
    {{ $attributes->class(['ki-case-reveal']) }}
>
    <div class="ki-case-reveal-media">
        <img src="{{ $image }}" alt="" loading="lazy">
    </div>
    <div class="ki-case-reveal-copy">
        @if($meta !== '')
            <p class="ki-case-reveal-label">{{ $meta }}</p>
        @endif
        @if($client !== '' && $client !== $headline)
            <p class="ki-case-reveal-client">{{ $client }}</p>
        @endif
        <h3 class="ki-case-reveal-title">{{ $headline }}</h3>
        @if($result)
            <p class="ki-case-reveal-result">{{ $result }}</p>
        @endif
        <span class="ki-case-image-card-cta">Read the story</span>
    </div>
</a>
