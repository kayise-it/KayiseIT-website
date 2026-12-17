<x-app-layout
    :title="config('app.name', 'KAYISE IT').' — Access denied'"
    description="You do not have permission to view this page."
    :noindex="true"
>
    @include('errors.partials.shell', [
        'code' => '403',
        'title' => 'Access denied',
        'lead' => 'You do not have permission to view this page. If you think that is a mistake, contact us or sign in with a different account.',
        'primaryHref' => url('/'),
        'primaryLabel' => 'Back to home',
        'secondaryHref' => auth()->check() && Route::has('dashboard') ? route('dashboard') : route('login'),
        'secondaryLabel' => auth()->check() ? 'Go to dashboard' : 'Sign in',
        'hint' => 'Need help? Email <a href="mailto:'.e(config('company.email')).'">'.e(config('company.email')).'</a>',
    ])
</x-app-layout>
