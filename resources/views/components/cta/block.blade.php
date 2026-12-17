@props([
    'template' => \App\Support\CtaTemplates::BLEED_CUTOUT,
    'headline' => null,
    'support' => null,
    'primaryLabel' => null,
    'secondaryLabel' => null,
    'microcopy' => null,
    'proof' => null,
    'kicker' => null,
    'image' => null,
    'imageAlt' => null,
    'primaryHref' => null,
    'secondaryHref' => null,
])

@php
    $cta = \App\Support\CtaTemplates::resolve($template, array_filter([
        'headline' => $headline,
        'support' => $support,
        'primary_label' => $primaryLabel,
        'secondary_label' => $secondaryLabel,
        'microcopy' => $microcopy,
        'proof' => $proof,
        'kicker' => $kicker,
        'image' => $image,
        'image_alt' => $imageAlt,
        'primary_href' => $primaryHref,
        'secondary_href' => $secondaryHref,
    ], static fn ($v) => $v !== null && $v !== ''));

    $layout = $cta['layout'] ?? 'band';
    $hasSecondary = filled($cta['secondary_label'] ?? null);
    $imageUrl = $cta['image_url'] ?? null;
    $creativeLayouts = ['bleed', 'float', 'slant', 'spotlight', 'orbit', 'punch'];
@endphp

<section
    {{ $attributes->class([
        'ki-cta',
        'ki-cta--'.$layout,
        'ki-cta--creative' => in_array($layout, $creativeLayouts, true),
    ]) }}
    data-cta-template="{{ $cta['key'] }}"
>
    @if($layout === 'bleed')
        <div class="ki-cta-stage ki-cta-stage--bleed">
            <div class="ki-cta-inner ki-cta-inner--bleed">
                <div class="ki-cta-copy">
                    @if(filled($cta['kicker']))
                        <p class="ki-cta-kicker">{{ $cta['kicker'] }}</p>
                    @endif
                    <h2 class="ki-cta-headline">{{ $cta['headline'] }}</h2>
                    @if(filled($cta['support']))
                        <p class="ki-cta-support">{{ $cta['support'] }}</p>
                    @endif
                    <div class="ki-cta-actions">
                        <a href="{{ $cta['primary_href'] }}" class="ki-btn ki-btn-on-dark">{{ $cta['primary_label'] }}</a>
                        @if($hasSecondary)
                            <a href="{{ $cta['secondary_href'] }}" class="ki-btn ki-btn-on-dark ki-btn-ghost">{{ $cta['secondary_label'] }}</a>
                        @endif
                    </div>
                </div>
            </div>
            @if($imageUrl)
                <div class="ki-cta-bleed" aria-hidden="false">
                    <img
                        src="{{ $imageUrl }}"
                        alt="{{ $cta['image_alt'] }}"
                        class="ki-cta-bleed-img"
                        loading="lazy"
                        decoding="async"
                    >
                </div>
            @endif
        </div>

    @elseif($layout === 'float')
        <div class="ki-cta-photo" @if($imageUrl) style="--ki-cta-photo: url('{{ $imageUrl }}')" @endif>
            <div class="ki-cta-inner ki-cta-inner--float">
                <div class="ki-cta-float-card">
                    @if(filled($cta['kicker']))
                        <p class="ki-cta-kicker ki-cta-kicker--on-light">{{ $cta['kicker'] }}</p>
                    @endif
                    <h2 class="ki-cta-headline">{{ $cta['headline'] }}</h2>
                    @if(filled($cta['support']))
                        <p class="ki-cta-support">{{ $cta['support'] }}</p>
                    @endif
                    <div class="ki-cta-actions">
                        <a href="{{ $cta['primary_href'] }}" class="ki-btn">{{ $cta['primary_label'] }}</a>
                        @if($hasSecondary)
                            <a href="{{ $cta['secondary_href'] }}" class="ki-btn ki-btn-ghost">{{ $cta['secondary_label'] }}</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    @elseif($layout === 'slant')
        <div class="ki-cta-slant">
            <div class="ki-cta-slant-panel">
                <div class="ki-cta-inner ki-cta-inner--slant">
                    @if(filled($cta['kicker']))
                        <p class="ki-cta-kicker">{{ $cta['kicker'] }}</p>
                    @endif
                    <h2 class="ki-cta-headline">{{ $cta['headline'] }}</h2>
                    @if(filled($cta['support']))
                        <p class="ki-cta-support">{{ $cta['support'] }}</p>
                    @endif
                    <div class="ki-cta-actions">
                        <a href="{{ $cta['primary_href'] }}" class="ki-btn ki-btn-on-dark">{{ $cta['primary_label'] }}</a>
                    </div>
                    @if(filled($cta['microcopy']))
                        <p class="ki-cta-micro">{{ $cta['microcopy'] }}</p>
                    @endif
                </div>
            </div>
            <div class="ki-cta-slant-media">
                @if($imageUrl)
                    <img src="{{ $imageUrl }}" alt="{{ $cta['image_alt'] }}" loading="lazy" decoding="async">
                @endif
            </div>
        </div>

    @elseif($layout === 'spotlight')
        <div class="ki-cta-stage ki-cta-stage--dark">
            <div class="ki-cta-glow" aria-hidden="true"></div>
            <div class="ki-cta-inner ki-cta-inner--spotlight">
                <div class="ki-cta-copy ki-cta-copy--center">
                    @if(filled($cta['kicker']))
                        <p class="ki-cta-kicker">{{ $cta['kicker'] }}</p>
                    @endif
                    <h2 class="ki-cta-headline">{{ $cta['headline'] }}</h2>
                    @if(filled($cta['support']))
                        <p class="ki-cta-support">{{ $cta['support'] }}</p>
                    @endif
                    <div class="ki-cta-actions ki-cta-actions--center">
                        <a href="{{ $cta['primary_href'] }}" class="ki-btn ki-btn-on-dark">{{ $cta['primary_label'] }}</a>
                        @if($hasSecondary)
                            <a href="{{ $cta['secondary_href'] }}" class="ki-btn ki-btn-on-dark ki-btn-ghost">{{ $cta['secondary_label'] }}</a>
                        @endif
                    </div>
                    @if(filled($cta['microcopy']))
                        <p class="ki-cta-micro ki-cta-micro--center">{{ $cta['microcopy'] }}</p>
                    @endif
                </div>
                @if($imageUrl)
                    <div class="ki-cta-rise">
                        <img src="{{ $imageUrl }}" alt="{{ $cta['image_alt'] }}" class="ki-cta-rise-img" loading="lazy" decoding="async">
                    </div>
                @endif
            </div>
        </div>

    @elseif($layout === 'orbit')
        <div class="ki-cta-stage">
            <div class="ki-cta-inner ki-cta-inner--orbit">
                <div class="ki-cta-orbit" aria-hidden="true">
                    @if($imageUrl)
                        <span class="ki-cta-orbit-ring ki-cta-orbit-ring--lg">
                            <img src="{{ $imageUrl }}" alt="" loading="lazy" decoding="async">
                        </span>
                        <span class="ki-cta-orbit-ring ki-cta-orbit-ring--md">
                            <img src="{{ $imageUrl }}" alt="" loading="lazy" decoding="async">
                        </span>
                        <span class="ki-cta-orbit-ring ki-cta-orbit-ring--sm"></span>
                    @endif
                </div>
                <div class="ki-cta-copy">
                    @if(filled($cta['kicker']))
                        <p class="ki-cta-kicker">{{ $cta['kicker'] }}</p>
                    @endif
                    <h2 class="ki-cta-headline">{{ $cta['headline'] }}</h2>
                    @if(filled($cta['support']))
                        <p class="ki-cta-support">{{ $cta['support'] }}</p>
                    @endif
                    @if(filled($cta['proof']))
                        <p class="ki-cta-proof ki-cta-proof--light">{{ $cta['proof'] }}</p>
                    @endif
                    <div class="ki-cta-actions">
                        <a href="{{ $cta['primary_href'] }}" class="ki-btn ki-btn-on-dark">{{ $cta['primary_label'] }}</a>
                        @if($hasSecondary)
                            <a href="{{ $cta['secondary_href'] }}" class="ki-btn ki-btn-on-dark ki-btn-ghost">{{ $cta['secondary_label'] }}</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    @elseif($layout === 'punch')
        <div class="ki-cta-stage ki-cta-stage--punch">
            <div class="ki-cta-inner ki-cta-inner--punch">
                <p class="ki-cta-punch-type" aria-hidden="true">{{ $cta['headline'] }}</p>
                <div class="ki-cta-copy ki-cta-copy--center">
                    @if(filled($cta['kicker']))
                        <p class="ki-cta-kicker">{{ $cta['kicker'] }}</p>
                    @endif
                    <h2 class="ki-cta-headline">{{ $cta['headline'] }}</h2>
                    @if(filled($cta['support']))
                        <p class="ki-cta-support">{{ $cta['support'] }}</p>
                    @endif
                    <div class="ki-cta-actions ki-cta-actions--center">
                        <a href="{{ $cta['primary_href'] }}" class="ki-btn ki-btn-on-dark">{{ $cta['primary_label'] }}</a>
                    </div>
                </div>
                @if($imageUrl)
                    <div class="ki-cta-punch-figure">
                        <img src="{{ $imageUrl }}" alt="{{ $cta['image_alt'] }}" loading="lazy" decoding="async">
                    </div>
                @endif
            </div>
        </div>

    @elseif($layout === 'split')
        <div class="ki-cta-inner">
            <div class="ki-cta-copy">
                <h2 class="ki-cta-headline">{{ $cta['headline'] }}</h2>
                @if(filled($cta['support']))
                    <p class="ki-cta-support">{{ $cta['support'] }}</p>
                @endif
                @if(filled($cta['microcopy']))
                    <p class="ki-cta-micro">{{ $cta['microcopy'] }}</p>
                @endif
            </div>
            <div class="ki-cta-actions">
                <a href="{{ $cta['primary_href'] }}" class="ki-btn">{{ $cta['primary_label'] }}</a>
                @if($hasSecondary)
                    <a href="{{ $cta['secondary_href'] }}" class="ki-btn ki-btn-ghost">{{ $cta['secondary_label'] }}</a>
                @endif
            </div>
        </div>

    @elseif($layout === 'bar')
        <div class="ki-cta-inner">
            <div class="ki-cta-bar-row">
                <div class="ki-cta-copy">
                    <p class="ki-cta-headline">{{ $cta['headline'] }}</p>
                    @if(filled($cta['support']))
                        <p class="ki-cta-support">{{ $cta['support'] }}</p>
                    @endif
                </div>
                <div class="ki-cta-actions">
                    @if(filled($cta['microcopy']))
                        <span class="ki-cta-badge">{{ $cta['microcopy'] }}</span>
                    @endif
                    <a href="{{ $cta['primary_href'] }}" class="ki-btn ki-btn-on-dark">{{ $cta['primary_label'] }}</a>
                </div>
            </div>
        </div>

    @elseif($layout === 'proof')
        <div class="ki-cta-inner">
            <div class="ki-cta-copy ki-cta-copy--center">
                <h2 class="ki-cta-headline">{{ $cta['headline'] }}</h2>
                @if(filled($cta['support']))
                    <p class="ki-cta-support">{{ $cta['support'] }}</p>
                @endif
            </div>
            <div class="ki-cta-actions ki-cta-actions--center">
                <a href="{{ $cta['primary_href'] }}" class="ki-btn">{{ $cta['primary_label'] }}</a>
            </div>
            @if(filled($cta['proof']))
                <p class="ki-cta-proof">{{ $cta['proof'] }}</p>
            @endif
        </div>

    @elseif(in_array($layout, ['band', 'consult'], true))
        <div class="ki-cta-inner">
            <div class="ki-cta-copy ki-cta-copy--center">
                <h2 class="ki-cta-headline">{{ $cta['headline'] }}</h2>
                @if(filled($cta['support']))
                    <p class="ki-cta-support">{{ $cta['support'] }}</p>
                @endif
            </div>
            <div class="ki-cta-actions ki-cta-actions--center">
                <a href="{{ $cta['primary_href'] }}" class="ki-btn ki-btn-on-dark">{{ $cta['primary_label'] }}</a>
                @if($hasSecondary)
                    <a href="{{ $cta['secondary_href'] }}" class="ki-btn ki-btn-on-dark ki-btn-ghost">{{ $cta['secondary_label'] }}</a>
                @endif
            </div>
            @if(filled($cta['microcopy']))
                <p class="ki-cta-micro ki-cta-micro--center">{{ $cta['microcopy'] }}</p>
            @endif
        </div>

    @else
        <div class="ki-cta-inner">
            <div class="ki-cta-copy {{ in_array($layout, ['hero', 'magnet', 'soft'], true) ? 'ki-cta-copy--center' : '' }}">
                <h2 class="ki-cta-headline">{{ $cta['headline'] }}</h2>
                @if(filled($cta['support']))
                    <p class="ki-cta-support">{{ $cta['support'] }}</p>
                @endif
            </div>
            <div class="ki-cta-actions {{ in_array($layout, ['hero', 'magnet', 'soft', 'dual'], true) ? 'ki-cta-actions--center' : '' }}">
                <a href="{{ $cta['primary_href'] }}" class="ki-btn">{{ $cta['primary_label'] }}</a>
                @if($hasSecondary)
                    <a href="{{ $cta['secondary_href'] }}" class="ki-btn ki-btn-ghost">{{ $cta['secondary_label'] }}</a>
                @endif
            </div>
            @if(filled($cta['microcopy']))
                <p class="ki-cta-micro {{ in_array($layout, ['hero', 'magnet', 'soft'], true) ? 'ki-cta-micro--center' : '' }}">{{ $cta['microcopy'] }}</p>
            @endif
        </div>
    @endif
</section>
