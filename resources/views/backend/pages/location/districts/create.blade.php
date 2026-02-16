<x-layouts.backend-layout :breadcrumbs="$breadcrumbs">
    <form action="{{ route('admin.districts.store') }}" method="POST">
        @csrf
        @include('backend.pages.location.districts.partials.form', ['district' => null])
    </form>
</x-layouts.backend-layout>
