<x-layouts.backend-layout :breadcrumbs="$breadcrumbs">
    <form action="{{ route('admin.unions.update', $union->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('backend.pages.location.unions.partials.form', ['union' => $union])
    </form>
</x-layouts.backend-layout>
