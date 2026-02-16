<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-md border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="p-5 space-y-4 sm:p-6">
                <!-- Name -->
                <div class="space-y-1">
                    <label for="name"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Name') }} <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" required
                        value="{{ old('name', $division->name ?? '') }}" class="form-control"
                        placeholder="{{ __('Division Name') }}">
                    @error('name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Bengali Name -->
                <div class="space-y-1">
                    <label for="bn_name"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Bengali Name') }}</label>
                    <input type="text" name="bn_name" id="bn_name"
                        value="{{ old('bn_name', $division->bn_name ?? '') }}" class="form-control"
                        placeholder="{{ __('Division Name in Bengali') }}">
                    @error('bn_name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- URL -->
                <div class="space-y-1">
                    <label for="url"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Website URL') }}</label>
                    <input type="text" name="url" id="url" value="{{ old('url', $division->url ?? '') }}"
                        class="form-control" placeholder="{{ __('https://www.dhakadiv.gov.bd') }}">
                    @error('url')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end">
            <x-buttons.submit-buttons cancelUrl="{{ route('admin.divisions.index') }}" />
        </div>
    </div>
</div>
