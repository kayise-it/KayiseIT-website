<x-app-layout
    :title="config('app.name', 'KAYISE IT').' — Be right back'"
    description="Something went wrong on our side. Please try again shortly."
    :noindex="true"
>
    @include('errors.partials.shell', [
        'code' => '500',
        'title' => 'Be right back',
        'lead' => 'We’re updating something on our side. Please try again in a few minutes.',
        'primaryHref' => url('/'),
        'primaryLabel' => 'Back to home',
        'secondaryHref' => route('contact'),
        'secondaryLabel' => 'Contact us',
        'hint' => 'Need help? Email <a href="mailto:'.e(config('company.email')).'">'.e(config('company.email')).'</a>',
    ])
</x-app-layout>
