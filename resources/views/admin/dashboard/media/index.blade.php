@extends('admin.dashboard.layout')

@section('page-title', 'Media')

@section('content')
<div class="ki-page">
    <div class="ki-panel">
        <x-media.library
            mode="page"
            :items="$media"
            collection="all"
            upload-collection="uploads"
            hint="Upload once, reuse across CTA, carousel, blogs, and more — same idea as WordPress media."
        />
    </div>
</div>
@endsection
