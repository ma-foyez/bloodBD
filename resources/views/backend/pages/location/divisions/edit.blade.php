<x-layouts.backend-layout :breadcrumbs="$breadcrumbs">
    <form action="{{ route('admin.divisions.update', $division->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('backend.pages.location.divisions.partials.form', ['division' => $division])
    </form>
</x-layouts.backend-layout>
