<x-layouts.backend-layout :breadcrumbs="$breadcrumbs">
    <form action="{{ route('admin.areas.update', $area->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('backend.pages.location.areas.partials.form', ['area' => $area])
    </form>
</x-layouts.backend-layout>
