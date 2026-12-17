<x-app-layout
    :title="config('app.name', 'KAYISE IT').' — Session expired'"
    description="Your session expired. Refresh the page and try again."
    :noindex="true"
>
    @include('errors.partials.shell', [
        'code' => '419',
        'title' => 'Session expired',
        'lead' => 'This form took too long to submit, so your session expired for security. Go back, refresh the page, and try again.',
        'primaryHref' => url()->previous() !== url()->current() ? url()->previous() : url('/'),
        'primaryLabel' => 'Go back',
        'secondaryHref' => url('/'),
        'secondaryLabel' => 'Back to home',
        'hint' => 'Still stuck? Email <a href="mailto:'.e(config('company.email')).'">'.e(config('company.email')).'</a>',
    ])
</x-app-layout>
