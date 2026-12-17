@props([
    'name' => 'cta_template',
    'selected' => null,
    'templates' => null,
    'funnel' => null,
    'showUseWhen' => true,
    'id' => 'cta-template-picker',
])

@php
    $catalog = $templates ?? \App\Support\CtaTemplates::forFunnel($funnel);
    $selected = $selected ?? \App\Support\CtaTemplates::defaultKey();
    if (! array_key_exists($selected, $catalog) && $catalog !== []) {
        $selected = array_key_first($catalog);
    }
@endphp

<div
    {{ $attributes->class(['ki-cta-picker']) }}
    x-data="{ selected: @js($selected) }"
    id="{{ $id }}"
>
    <input type="hidden" name="{{ $name }}" :value="selected" value="{{ $selected }}">

    <div class="ki-cta-picker-grid" role="radiogroup" aria-label="CTA template">
        @foreach ($catalog as $key => $meta)
            <button
                type="button"
                role="radio"
                :aria-checked="selected === '{{ $key }}'"
                @click="selected = '{{ $key }}'; $dispatch('cta-template-selected', { key: '{{ $key }}', meta: @js($meta) })"
                class="ki-cta-picker-card"
                :class="selected === '{{ $key }}' ? 'is-selected' : ''"
            >
                <div class="ki-cta-picker-mini ki-cta-picker-mini--{{ $meta['layout'] }}">
                    <span class="ki-cta-picker-mini-line"></span>
                    <span class="ki-cta-picker-mini-line ki-cta-picker-mini-line--short"></span>
                    <span class="ki-cta-picker-mini-btn"></span>
                    @if(($meta['layout'] ?? '') === 'dual')
                        <span class="ki-cta-picker-mini-btn ki-cta-picker-mini-btn--ghost"></span>
                    @endif
                </div>
                <div class="ki-cta-picker-meta">
                    <div class="ki-cta-picker-head">
                        <div>
                            <p class="ki-cta-picker-label">{{ $meta['label'] }}</p>
                            <p class="ki-cta-picker-tagline">{{ $meta['tagline'] }}</p>
                        </div>
                        <span
                            class="ki-cta-picker-radio"
                            :class="selected === '{{ $key }}' ? 'is-on' : ''"
                            aria-hidden="true"
                        ></span>
                    </div>
                    @if($showUseWhen)
                        <p class="ki-cta-picker-use">{{ $meta['use_when'] }}</p>
                    @endif
                    <div class="ki-cta-picker-tags">
                        @if(!empty($meta['creative']))
                            <span class="ki-badge">Creative</span>
                        @endif
                        @foreach ($meta['funnel'] as $stage)
                            <span class="ki-badge">{{ \App\Support\CtaTemplates::funnelStages()[$stage]['label'] ?? $stage }}</span>
                        @endforeach
                    </div>
                </div>
            </button>
        @endforeach
    </div>
</div>
