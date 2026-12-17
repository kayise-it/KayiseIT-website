<x-app-layout
    :title="config('app.name', 'KAYISE IT').' — Undergoing maintenance'"
    description="The site is temporarily down for maintenance."
    :noindex="true"
>
    @include('errors.partials.shell', [
        'code' => '503',
        'title' => 'Undergoing maintenance',
        'lead' => 'We’re doing a short update. The site will be back shortly — please try again in a few minutes.',
        'primaryHref' => url('/'),
        'primaryLabel' => 'Try home page',
        'secondaryHref' => 'mailto:'.config('company.email'),
        'secondaryLabel' => 'Email us',
        'links' => [],
        'hint' => 'Urgent? Call <a href="'.e(\App\Support\CompanyProfile::phoneHref()).'">'.e(config('company.phone')).'</a>',
    ])
</x-app-layout>
