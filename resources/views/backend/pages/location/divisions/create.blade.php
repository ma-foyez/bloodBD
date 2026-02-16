<x-layouts.backend-layout :breadcrumbs="$breadcrumbs">
    <form action="{{ route('admin.divisions.store') }}" method="POST">
        @csrf
        @include('backend.pages.location.divisions.partials.form', ['division' => null])
    </form>
</x-layouts.backend-layout>
