<x-layouts.backend-layout :breadcrumbs="$breadcrumbs">
    <form action="{{ route('admin.unions.store') }}" method="POST">
        @csrf
        @include('backend.pages.location.unions.partials.form', ['union' => null])
    </form>
</x-layouts.backend-layout>
