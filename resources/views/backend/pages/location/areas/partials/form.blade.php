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
                                {{ old('division_id', $currentDivisionId ?? '') == $id ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- District -->
                <div class="space-y-1">
                    <label for="district_id"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('District') }} <span
                            class="text-red-500">*</span></label>
                    <select name="district_id" id="district_id" required class="form-control"
                        {{ empty($districts) ? 'disabled' : '' }}>
                        <option value="">{{ __('Select District') }}</option>
                        @if (!empty($districts))
                            @foreach ($districts as $id => $name)
                                <option value="{{ $id }}"
                                    {{ old('district_id', $area->district_id ?? '') == $id ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @error('district_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Name -->
                <div class="space-y-1">
                    <label for="name"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Name') }} <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" required
                        value="{{ old('name', $area->name ?? '') }}" class="form-control"
                        placeholder="{{ __('Area Name') }}">
                    @error('name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Bengali Name -->
                <div class="space-y-1">
                    <label for="bn_name"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Bengali Name') }}</label>
                    <input type="text" name="bn_name" id="bn_name"
                        value="{{ old('bn_name', $area->bn_name ?? '') }}" class="form-control"
                        placeholder="{{ __('Area Name in Bengali') }}">
                    @error('bn_name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- URL -->
                <div class="space-y-1">
                    <label for="url"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Website URL') }}</label>
                    <input type="text" name="url" id="url" value="{{ old('url', $area->url ?? '') }}"
                        class="form-control" placeholder="{{ __('Website URL') }}">
                    @error('url')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end">
            <x-buttons.submit-buttons cancelUrl="{{ route('admin.areas.index') }}" />
        </div>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const divisionSelect = document.getElementById('division_id');
            const districtSelect = document.getElementById('district_id');

            divisionSelect.addEventListener('change', function() {
                const divisionId = this.value;
                districtSelect.innerHTML = '<option value="">{{ __('Select District') }}</option>';
                districtSelect.disabled = true;

                if (divisionId) {
                    axios.get(`{{ route('admin.api.locations.districts', '') }}/${divisionId}`)
                        .then(response => {
                            const districts = response.data;
                            if (districts.length > 0) {
                                districts.forEach(district => {
                                    const option = document.createElement('option');
                                    option.value = district.id;
                                    option.textContent = district.name;
                                    districtSelect.appendChild(option);
                                });
                                districtSelect.disabled = false;
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching districts:', error);
                        });
                }
            });
        });
    </script>
@endpush
