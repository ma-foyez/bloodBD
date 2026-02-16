<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-md border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="p-5 space-y-4 sm:p-6">
                <!-- Division -->
                <div class="space-y-1">
                    <label for="division_id"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Division') }} <span
                            class="text-red-500">*</span></label>
                    <select name="division_id" id="division_id" required class="form-control">
                        <option value="">{{ __('Select Division') }}</option>
                        @foreach ($divisions as $id => $name)
                            <option value="{{ $id }}"
                                {{ old('division_id', $district->division_id ?? '') == $id ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                    @error('division_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Name -->
                <div class="space-y-1">
                    <label for="name"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Name') }} <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" required
                        value="{{ old('name', $district->name ?? '') }}" class="form-control"
                        placeholder="{{ __('District Name') }}">
                    @error('name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Bengali Name -->
                <div class="space-y-1">
                    <label for="bn_name"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Bengali Name') }}</label>
                    <input type="text" name="bn_name" id="bn_name"
                        value="{{ old('bn_name', $district->bn_name ?? '') }}" class="form-control"
                        placeholder="{{ __('District Name in Bengali') }}">
                    @error('bn_name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Lat -->
                <div class="space-y-1">
                    <label for="lat"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Latitude') }}</label>
                    <input type="text" name="lat" id="lat" value="{{ old('lat', $district->lat ?? '') }}"
                        class="form-control" placeholder="{{ __('Latitude') }}">
                </div>

                <!-- Lon -->
                <div class="space-y-1">
                    <label for="lon"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Longitude') }}</label>
                    <input type="text" name="lon" id="lon" value="{{ old('lon', $district->lon ?? '') }}"
                        class="form-control" placeholder="{{ __('Longitude') }}">
                </div>

                <!-- URL -->
                <div class="space-y-1">
                    <label for="url"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Website URL') }}</label>
                    <input type="text" name="url" id="url" value="{{ old('url', $district->url ?? '') }}"
                        class="form-control" placeholder="{{ __('https://www.dhaka.gov.bd') }}">
                    @error('url')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end">
            <x-buttons.submit-buttons cancelUrl="{{ route('admin.districts.index') }}" />
        </div>
    </div>
</div>
