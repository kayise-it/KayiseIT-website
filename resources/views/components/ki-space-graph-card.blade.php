{{--
  Space graph card. The line is painted on this card's canvas.
  The page clones this template for every line (Add card).

  Usage:
    <x-ki-space-graph-card />
--}}
<template id="ki-space-graph-card-tpl">
    <div class="ki-space-graph-card">
        <canvas class="ki-space-graph-card__plot" aria-hidden="true"></canvas>
        <div class="ki-space-graph-card__anchor">
            <button type="button" class="ki-space-graph-card__face"></button>
            <button type="button" class="ki-space-graph-card__close" aria-label="Close">&times;</button>
        </div>
    </div>
</template>
