<x-layouts.backend-layout :breadcrumbs="$breadcrumbs">
    <form action="{{ route('admin.areas.store') }}" method="POST">
        @csrf
        @include('backend.pages.location.areas.partials.form', ['area' => null])
    </form>
</x-layouts.backend-layout>
