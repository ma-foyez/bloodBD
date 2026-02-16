<x-layouts.backend-layout :breadcrumbs="$breadcrumbs">
    <form action="{{ route('admin.districts.update', $district->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('backend.pages.location.districts.partials.form', ['district' => $district])
    </form>
</x-layouts.backend-layout>
