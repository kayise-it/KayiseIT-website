<x-app-layout
    :title="config('app.name', 'KAYISE IT').' — Too many requests'"
    description="Too many requests were sent. Please wait and try again."
    :noindex="true"
>
    @include('errors.partials.shell', [
        'code' => '429',
        'title' => 'Too many requests',
        'lead' => 'You’ve sent too many requests in a short time. Wait a moment, then try again.',
        'primaryHref' => url('/'),
        'primaryLabel' => 'Back to home',
        'secondaryHref' => route('contact'),
        'secondaryLabel' => 'Contact us',
        'hint' => 'If this keeps happening, email <a href="mailto:'.e(config('company.email')).'">'.e(config('company.email')).'</a>',
    ])
</x-app-layout>
