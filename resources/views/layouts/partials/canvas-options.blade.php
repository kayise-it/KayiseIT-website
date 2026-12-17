@php
    $options = [
        ['class' => 'ki-canvas-playground', 'label' => 'Playground', 'master' => true],
        ['class' => 'ki-canvas-grid', 'label' => 'Grid', 'master' => false],
        ['class' => 'ki-canvas-lines', 'label' => 'Lines', 'master' => false],
        ['class' => 'ki-canvas-animation', 'label' => 'Animation lines', 'master' => false],
    ];
@endphp
@foreach ($options as $index => $option)
    <div class="kayise-nav-cascade-item" style="--nav-cascade-i: {{ $index }}">
        <label class="kayise-nav-canvas-option {{ $option['master'] ? 'kayise-nav-canvas-option--master' : '' }}">
            <input type="checkbox" class="{{ $option['class'] }}" checked>
            {{ $option['label'] }}
        </label>
    </div>
@endforeach
