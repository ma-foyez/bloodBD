<x-layouts.backend-layout :breadcrumbs="$breadcrumbs">
    <x-slot name="breadcrumbsData">
        <x-breadcrumbs :breadcrumbs="$breadcrumbs">
            <x-slot name="title_after">
                <a href="{{ route('admin.districts.create') }}" class="btn btn-sm btn-primary">
                    <iconify-icon icon="lucide:plus" class="mr-1"></iconify-icon>
                    {{ __('New District') }}
                </a>
            </x-slot>
        </x-breadcrumbs>
    </x-slot>

    @livewire('datatable.district-datatable', ['lazy' => true])

</x-layouts.backend-layout>
