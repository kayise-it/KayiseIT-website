{{--
  KiPerspectiveGrid — reusable one-point perspective guide
  (slice rays + nested depth rectangles + horizon + VP).
  Logic: resources/js/ki-perspective-grid.js (window.KiPerspectiveGrid).

  Usage (canvas host draws via JS):
    <x-ki-perspective-grid />
    then: KiPerspectiveGrid.create({ host, enabled: true, showGrid: true, showLines: true, showAnimationLines: true }).draw(ctx, ox, oy, w, h)

  Toggle grid (depth rectangles): instance.toggleGrid() / instance.setShowGrid(false)
  Toggle lines (vanishing rays, ticks, labels, horizon): instance.toggleLines() / instance.setShowLines(false)
  Toggle animation lines (card paths and runway strokes): instance.toggleAnimationLines() / instance.setShowAnimationLines(false)
  setShowDepthRects is the same switch as setShowGrid.
--}}
@props([
    'enabled' => true,
    'sliceCount' => 24,
    'depthLayers' => 30,
    'showDepthRects' => true,
    'showGrid' => null,
    'showLines' => true,
    'showAnimationLines' => true,
])
@php
    $gridOn = $showGrid === null ? (bool) $showDepthRects : (bool) $showGrid;
@endphp
<div
    {{ $attributes->class('ki-perspective-grid') }}
    data-ki-perspective-grid
    data-ki-perspective-enabled="{{ $enabled ? '1' : '0' }}"
    data-ki-perspective-slices="{{ (int) $sliceCount }}"
    data-ki-perspective-depths="{{ (int) $depthLayers }}"
    data-ki-perspective-depth-rects="{{ $gridOn ? '1' : '0' }}"
    data-ki-perspective-grid-visible="{{ $gridOn ? '1' : '0' }}"
    data-ki-perspective-lines="{{ $showLines ? '1' : '0' }}"
    data-ki-perspective-animation-lines="{{ $showAnimationLines ? '1' : '0' }}"
    hidden
    aria-hidden="true"
></div>
