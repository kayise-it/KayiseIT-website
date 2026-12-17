@props([
    'name',
    'id' => null,
    'value' => '',
    'options' => [],
    'label' => 'Choose',
    'searchable' => false,
    'searchPlaceholder' => 'Search country',
])

@php
    $normalized = [];
    foreach ($options as $key => $option) {
        if (is_array($option) && array_key_exists('value', $option)) {
            $normalized[] = ['value' => (string) $option['value'], 'label' => (string) ($option['label'] ?? '')];
        } else {
            $normalized[] = ['value' => (string) $key, 'label' => (string) $option];
        }
    }
    $current = (string) $value;
    $known = array_column($normalized, 'value');
    if ($current === '' || ! in_array($current, $known, true)) {
        $current = $normalized[0]['value'] ?? '';
    }
    $selectedMarked = false;
@endphp

<div {{ $attributes->merge(['class' => 'ki-dropdown']) }} data-ki-dropdown>
    <input type="hidden" name="{{ $name }}" id="{{ $id }}" value="{{ $current }}" data-ki-dropdown-input>
    <button type="button" class="ki-dropdown-toggle" data-ki-dropdown-toggle aria-haspopup="listbox" aria-expanded="false" aria-label="{{ $label }}">
        <span data-ki-dropdown-label>{{ $current }}</span>
        <svg viewBox="0 0 20 20" aria-hidden="true" class="ki-dropdown-chevron">
            <path d="M5.5 7.5 10 12l4.5-4.5" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>
    <div class="ki-dropdown-menu" data-ki-dropdown-menu role="listbox" aria-label="{{ $label }}">
        @if($searchable)
            <div class="ki-dropdown-search">
                <input type="text" data-ki-dropdown-search placeholder="{{ $searchPlaceholder }}" aria-label="{{ $searchPlaceholder }}" autocomplete="off" spellcheck="false">
            </div>
        @endif
        <div class="ki-dropdown-options">
            <p class="ki-dropdown-empty" data-ki-dropdown-empty hidden>No country matches.</p>
            @foreach ($normalized as $option)
                @php
                    $isSelected = ! $selectedMarked && $option['value'] === $current;
                    if ($isSelected) {
                        $selectedMarked = true;
                    }
                @endphp
                <button
                    type="button"
                    class="ki-dropdown-option{{ $isSelected ? ' is-selected' : '' }}"
                    role="option"
                    data-ki-dropdown-option
                    data-value="{{ $option['value'] }}"
                    data-search="{{ $option['value'] }} {{ $option['label'] }}"
                    aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                >
                    <span class="ki-dropdown-code">{{ $option['value'] }}</span>
                    <span>{{ $option['label'] }}</span>
                </button>
            @endforeach
        </div>
    </div>
</div>

@once
    <style>
        .ki-dropdown {
            position: relative;
            width: 100%;
            font-family: inherit;
            color: var(--ki-text-strong, #1a1a1a);
        }
        .ki-dropdown-toggle {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.35rem;
            width: 100%;
            height: var(--ki-control-height, 2.75rem);
            padding: 0 0.75rem;
            border: 1px solid var(--ki-border-input, #d1d5db);
            border-radius: 0.5rem;
            background: #fff;
            color: var(--ki-text-strong, #1a1a1a);
            font: inherit;
            font-size: 0.875rem;
            line-height: 1.25rem;
            text-align: left;
            cursor: pointer;
        }
        .ki-dropdown-toggle:focus,
        .ki-dropdown.is-open .ki-dropdown-toggle {
            outline: none;
            border-color: var(--ki-blue, #183ea4);
            box-shadow: 0 0 0 3px rgba(24, 62, 164, 0.18);
        }
        .ki-dropdown-chevron {
            width: 0.9rem;
            height: 0.9rem;
            flex: 0 0 auto;
            color: var(--ki-navy, #0f172a);
        }
        .ki-dropdown.is-open .ki-dropdown-chevron {
            transform: rotate(180deg);
        }
        .ki-dropdown-menu {
            display: none;
            position: absolute;
            z-index: 50;
            top: calc(100% + 0.35rem);
            left: 0;
            width: 16.5rem;
            max-height: 16rem;
            flex-direction: column;
            overflow: hidden;
            background: #fff;
            color: var(--ki-text-strong, #1a1a1a);
            border: 1px solid var(--ki-border-input, #d1d5db);
            border-radius: 0.5rem;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.16);
        }
        .ki-dropdown.is-open .ki-dropdown-menu {
            display: flex;
        }
        .ki-dropdown-search {
            flex: 0 0 auto;
            padding: 0.5rem;
            border-bottom: 1px solid var(--ki-border-input, #d1d5db);
            background: #fff;
        }
        .ki-dropdown-search input {
            display: block;
            width: 100%;
            height: 2.25rem;
            margin: 0;
            padding: 0 0.75rem;
            border: 1px solid var(--ki-border-input, #d1d5db);
            border-radius: 0.375rem;
            background: #fff;
            color: var(--ki-text-strong, #1a1a1a);
            font: inherit;
            font-size: 0.875rem;
            line-height: 1.25rem;
            box-shadow: none;
        }
        .ki-dropdown-search input:focus {
            outline: none;
            border-color: var(--ki-blue, #183ea4);
            box-shadow: 0 0 0 3px rgba(24, 62, 164, 0.18);
        }
        .ki-dropdown-options {
            overflow: auto;
            padding: 0.25rem;
            scrollbar-width: thin;
            scrollbar-color: var(--ki-blue, #183ea4) transparent;
        }
        .ki-dropdown-options::-webkit-scrollbar {
            width: 8px;
            height: 8px;
            background: transparent;
        }
        .ki-dropdown-options::-webkit-scrollbar-track,
        .ki-dropdown-options::-webkit-scrollbar-corner,
        .ki-dropdown-options::-webkit-scrollbar-button {
            background: transparent;
            height: 0;
            width: 0;
        }
        .ki-dropdown-options::-webkit-scrollbar-thumb {
            background: var(--ki-blue, #183ea4);
            border-radius: 999px;
            border: 2px solid transparent;
            background-clip: padding-box;
        }
        .ki-dropdown-empty {
            margin: 0;
            padding: 0.65rem 0.75rem;
            color: var(--ki-text-strong, #1a1a1a);
            font-size: 0.875rem;
        }
        .ki-dropdown-option[hidden] {
            display: none;
        }
        .ki-dropdown-option {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            width: 100%;
            padding: 0.5rem 0.75rem;
            border: 0;
            border-radius: 0.375rem;
            background: transparent;
            color: var(--ki-text-strong, #1a1a1a);
            font: inherit;
            font-size: 0.875rem;
            line-height: 1.25rem;
            text-align: left;
            cursor: pointer;
        }
        .ki-dropdown-option:hover,
        .ki-dropdown-option:focus,
        .ki-dropdown-option.is-selected {
            outline: none;
            background: var(--ki-blue-50, #f0f4ff);
            color: var(--ki-blue, #183ea4);
        }
        .ki-dropdown-code {
            flex: 0 0 3.25rem;
            font-weight: 600;
        }
        dialog:has(.ki-dropdown.is-open) {
            overflow: visible;
        }
    </style>
    <script>
        (function () {
            function closeAll(except) {
                document.querySelectorAll('[data-ki-dropdown].is-open').forEach(function (root) {
                    if (root === except) return;
                    root.classList.remove('is-open');
                    var toggle = root.querySelector('[data-ki-dropdown-toggle]');
                    if (toggle) toggle.setAttribute('aria-expanded', 'false');
                });
            }

            function filter(root, query) {
                var q = (query || '').trim().toLowerCase();
                var shown = 0;
                root.querySelectorAll('[data-ki-dropdown-option]').forEach(function (option) {
                    var hay = (option.getAttribute('data-search') || '').toLowerCase();
                    var match = q === '' || hay.indexOf(q) !== -1;
                    option.hidden = !match;
                    if (match) shown += 1;
                });
                var empty = root.querySelector('[data-ki-dropdown-empty]');
                if (empty) empty.hidden = shown !== 0;
            }

            function open(root) {
                closeAll(null);
                root.classList.add('is-open');
                var toggle = root.querySelector('[data-ki-dropdown-toggle]');
                if (toggle) toggle.setAttribute('aria-expanded', 'true');
                var search = root.querySelector('[data-ki-dropdown-search]');
                if (search) {
                    search.value = '';
                    filter(root, '');
                    search.focus();
                }
            }

            function choose(root, value, picked) {
                var input = root.querySelector('[data-ki-dropdown-input]');
                var label = root.querySelector('[data-ki-dropdown-label]');
                if (input) input.value = value;
                if (label) label.textContent = value;
                var marked = false;
                root.querySelectorAll('[data-ki-dropdown-option]').forEach(function (option) {
                    var on = picked ? option === picked : (!marked && option.getAttribute('data-value') === value);
                    if (on) marked = true;
                    option.classList.toggle('is-selected', on);
                    option.setAttribute('aria-selected', on ? 'true' : 'false');
                });
                closeAll(null);
                if (input) input.dispatchEvent(new Event('change', { bubbles: true }));
            }

            document.addEventListener('click', function (event) {
                var option = event.target.closest && event.target.closest('[data-ki-dropdown-option]');
                if (option && !option.hidden) {
                    choose(option.closest('[data-ki-dropdown]'), option.getAttribute('data-value') || '', option);
                    return;
                }
                if (event.target.closest && event.target.closest('[data-ki-dropdown-menu]')) return;
                var toggle = event.target.closest && event.target.closest('[data-ki-dropdown-toggle]');
                if (toggle) {
                    var root = toggle.closest('[data-ki-dropdown]');
                    var already = root.classList.contains('is-open');
                    closeAll(null);
                    if (!already) open(root);
                    return;
                }
                closeAll(null);
            });

            document.addEventListener('input', function (event) {
                if (!event.target.matches || !event.target.matches('[data-ki-dropdown-search]')) return;
                filter(event.target.closest('[data-ki-dropdown]'), event.target.value);
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeAll(null);
                    return;
                }
                var search = event.target.matches && event.target.matches('[data-ki-dropdown-search]') ? event.target : null;
                if (!search || event.key !== 'Enter') return;
                event.preventDefault();
                var first = search.closest('[data-ki-dropdown]').querySelector('[data-ki-dropdown-option]:not([hidden])');
                if (first) choose(search.closest('[data-ki-dropdown]'), first.getAttribute('data-value') || '', first);
            });

            document.addEventListener('reset', function (event) {
                if (!event.target || !event.target.querySelectorAll) return;
                window.setTimeout(function () {
                    event.target.querySelectorAll('[data-ki-dropdown]').forEach(function (root) {
                        var input = root.querySelector('[data-ki-dropdown-input]');
                        if (input) choose(root, input.value);
                    });
                }, 0);
            }, true);
        })();
    </script>
@endonce
