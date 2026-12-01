<x-app-layout>
    <x-page-header
        title="Case studies"
        subtitle="Completed work"
        description="Stories of problems we finished, with the numbers clients can take into a meeting."
        hero-id="case-studies-hero"
        background-image="images/KayiseIT-Team.jpg"
        height="h-96" />

    <section class="bg-white py-16">
        <div class="container mx-auto px-4 max-w-7xl">
            @if($availableTypes->count() > 1)
                <nav class="ki-case-filters" aria-label="Filter case studies by service">
                    <a
                        href="{{ route('case-studies.index') }}"
                        class="ki-case-filter {{ $activeType ? '' : 'is-active' }}"
                        @if(! $activeType) aria-current="page" @endif
                    >All</a>
                    @foreach($availableTypes as $type)
                        <a
                            href="{{ route('case-studies.index', ['type' => $type['key']]) }}"
                            class="ki-case-filter {{ $activeType === $type['key'] ? 'is-active' : '' }}"
                            @if($activeType === $type['key']) aria-current="page" @endif
                        >{{ $type['label'] }}</a>
                    @endforeach
                </nav>
            @endif

            @if($featured)
                <a href="{{ route('case-studies.show', $featured->slug) }}" class="ki-case-featured-image">
                    <img src="{{ $featured->coverImageUrl() }}" alt="{{ $featured->publicHeadline() }}">
                    <div class="ki-case-featured-image-body">
                        <span class="ki-kicker ki-kicker-left">Featured · {{ $featured->typeLabel() }}</span>
                        @if($featured->client_name)
                            <p class="ki-media-date mb-2">{{ $featured->client_name }}</p>
                        @endif
                        <h2>{{ $featured->publicHeadline() }}</h2>
                        @if($featured->primaryResult())
                            <p class="ki-case-featured-image-result">{{ $featured->primaryResult() }}</p>
                        @endif
                        <span class="ki-case-image-card-cta">Read the story</span>
                    </div>
                </a>
            @endif

            @if($caseStudies->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 {{ $featured ? 'mt-12' : '' }}">
                    @foreach($caseStudies as $caseStudy)
                        <x-case-study-card :case-study="$caseStudy" />
                    @endforeach
                </div>
            @elseif(! $featured)
                <div class="text-center py-16">
                    @if($activeType)
                        <p class="text-gray-600 mb-6">No {{ strtolower(\App\Support\CaseStudyTypes::label($activeType)) }} case studies are published yet.</p>
                        <a href="{{ route('case-studies.index') }}" class="ki-btn">View all case studies</a>
                    @else
                        <p class="text-gray-600 mb-6">Case studies will appear here once they are published from the dashboard.</p>
                        <a href="{{ route('contact') }}" class="ki-btn">Talk about a project</a>
                    @endif
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
