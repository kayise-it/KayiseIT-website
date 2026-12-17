<x-app-layout
    :title="config('app.name', 'KAYISE IT').' — Page not found'"
    description="The page you requested could not be found."
    :noindex="true"
>
    @include('errors.partials.shell', [
        'code' => '404',
        'title' => 'Page not found',
        'lead' => 'That address doesn’t lead anywhere on our site. It may have moved, or it isn’t available right now.',
        'hint' => 'Need help? Email <a href="mailto:'.e(config('company.email')).'">'.e(config('company.email')).'</a>',
    ])
</x-app-layout>
