{{--
  Shared public error body (used inside <x-app-layout>).
  Props: $code, $title, $lead,
         optional $primaryHref, $primaryLabel, $secondaryHref, $secondaryLabel,
         optional $links (array of ['href' =>, 'label' =>]),
         optional $hint (HTML-safe string built by caller).
--}}
@php
    $primaryHref = $primaryHref ?? url('/');
    $primaryLabel = $primaryLabel ?? 'Back to home';
    $secondaryHref = $secondaryHref ?? route('contact');
    $secondaryLabel = $secondaryLabel ?? 'Contact us';
    $links = $links ?? [
        ['href' => route('services'), 'label' => 'Services'],
        ['href' => route('about'), 'label' => 'About'],
        ['href' => route('programs'), 'label' => 'Programs'],
    ];
@endphp

<style>
    .ki-error {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: calc(100vh - 16rem);
        padding: var(--ki-space-12, 3rem) var(--ki-space-6, 1.5rem);
        text-align: center;
        background: #05080f;
        color: #f8fafc;
        overflow: hidden;
    }

    .ki-error__glow {
        position: absolute;
        inset: 0;
        pointer-events: none;
        background:
            radial-gradient(ellipse 60% 40% at 50% 35%, rgba(63, 171, 95, 0.12), transparent 70%),
            radial-gradient(ellipse 40% 30% at 80% 80%, rgba(24, 62, 164, 0.08), transparent 65%);
        animation: ki-error-glow 8s ease-in-out infinite alternate;
    }

    @keyframes ki-error-glow {
        from { opacity: 0.7; transform: scale(1); }
        to { opacity: 1; transform: scale(1.04); }
    }

    .ki-error__inner {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 36rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: var(--ki-space-6, 1.5rem);
        animation: ki-error-rise 0.6s ease-out both;
    }

    @keyframes ki-error-rise {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .ki-error__code {
        margin: 0;
        color: var(--ki-green-400, #3fab5f);
        font-family: var(--ki-font), "Montserrat", sans-serif;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }

    .ki-error__title {
        margin: 0;
        font-family: var(--ki-font), "Montserrat", sans-serif;
        font-size: clamp(1.75rem, 4vw, 2.5rem);
        font-weight: 600;
        line-height: 1.15;
        letter-spacing: -0.03em;
        text-wrap: balance;
    }

    .ki-error__lead {
        margin: 0;
        max-width: 28rem;
        color: var(--ki-text-on-dark-muted, #94a3b8);
        font-family: var(--ki-font), "Montserrat", sans-serif;
        font-size: 1.0625rem;
        line-height: 1.55;
    }

    .ki-error__actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: var(--ki-space-3, 0.75rem);
        margin-top: var(--ki-space-2, 0.5rem);
    }

    .ki-error__btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        padding: 0 var(--ki-space-6, 1.5rem);
        background: var(--ki-green, #28663d);
        color: #fff;
        font-family: var(--ki-font), "Montserrat", sans-serif;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        border-radius: 2px;
        border: none;
        transition: background 0.15s ease;
    }

    .ki-error__btn:hover { background: var(--ki-green-800, #1a5a2f); color: #fff; }

    .ki-error__btn--ghost {
        background: transparent;
        color: var(--ki-text-on-dark, #cbd5e1);
        border: 1px solid rgba(255, 255, 255, 0.18);
    }

    .ki-error__btn--ghost:hover {
        background: rgba(255, 255, 255, 0.06);
        color: #fff;
        border-color: rgba(255, 255, 255, 0.28);
    }

    .ki-error__btn:focus-visible {
        outline: 2px solid var(--ki-focus, #93c5fd);
        outline-offset: 2px;
    }

    .ki-error__links {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: var(--ki-space-2, 0.5rem) var(--ki-space-6, 1.5rem);
        margin: 0;
        padding: 0;
        list-style: none;
        font-family: var(--ki-font), "Montserrat", sans-serif;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .ki-error__links a {
        color: var(--ki-text-on-dark-muted, #94a3b8);
        text-decoration: none;
    }

    .ki-error__links a:hover { color: #fff; }

    .ki-error__links a:focus-visible {
        outline: 2px solid var(--ki-focus, #93c5fd);
        outline-offset: 2px;
    }

    .ki-error__hint {
        margin: 0;
        color: var(--ki-text-on-dark-muted, #94a3b8);
        font-family: var(--ki-font), "Montserrat", sans-serif;
        font-size: 0.8125rem;
        line-height: 1.5;
    }

    .ki-error__hint a {
        color: var(--ki-green-400, #3fab5f);
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .ki-error__hint a:hover { color: #fff; }
</style>

<section class="ki-error" aria-labelledby="ki-error-title">
    <div class="ki-error__glow" aria-hidden="true"></div>
    <div class="ki-error__inner">
        <p class="ki-error__code">Error {{ $code }}</p>
        <h1 class="ki-error__title" id="ki-error-title">{{ $title }}</h1>
        <p class="ki-error__lead">{{ $lead }}</p>

        <div class="ki-error__actions">
            <a class="ki-error__btn" href="{{ $primaryHref }}">{{ $primaryLabel }}</a>
            @if($secondaryHref && $secondaryLabel)
                <a class="ki-error__btn ki-error__btn--ghost" href="{{ $secondaryHref }}">{{ $secondaryLabel }}</a>
            @endif
        </div>

        @if(count($links))
            <ul class="ki-error__links">
                @foreach($links as $link)
                    <li><a href="{{ $link['href'] }}">{{ $link['label'] }}</a></li>
                @endforeach
            </ul>
        @endif

        @if(! empty($hint))
            <p class="ki-error__hint">{!! $hint !!}</p>
        @endif
    </div>
</section>
