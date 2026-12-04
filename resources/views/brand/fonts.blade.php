@php $brandCss = \App\Support\BrandKit::websiteCss(); @endphp
@if($brandCss !== '')
    <style>{!! $brandCss !!}</style>
@endif
