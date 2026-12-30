@php
    $locationTree = $locationData ?? [];
    $isFallbackTree = empty($locationTree);

    if ($isFallbackTree) {
        $locationTree = [
            ['id' => null, 'name' => __('locations.governorates.cairo'), 'slug' => 'cairo', 'cities' => [
                ['id' => null, 'name' => __('locations.cities.maadi'), 'slug' => 'maadi', 'zones' => []],
                ['id' => null, 'name' => __('locations.cities.zamalek'), 'slug' => 'zamalek', 'zones' => []],
                ['id' => null, 'name' => __('locations.cities.new-cairo'), 'slug' => 'new-cairo', 'zones' => []],
                ['id' => null, 'name' => __('locations.cities.heliopolis'), 'slug' => 'heliopolis', 'zones' => []],
                ['id' => null, 'name' => __('locations.cities.nasr-city'), 'slug' => 'nasr-city', 'zones' => []],
            ]],
            ['id' => null, 'name' => __('locations.governorates.alexandria'), 'slug' => 'alexandria', 'cities' => [
                ['id' => null, 'name' => __('locations.cities.smouha'), 'slug' => 'smouha', 'zones' => []],
                ['id' => null, 'name' => __('locations.cities.sidi-gaber'), 'slug' => 'sidi-gaber', 'zones' => []],
                ['id' => null, 'name' => __('locations.cities.stanley'), 'slug' => 'stanley', 'zones' => []],
            ]],
            ['id' => null, 'name' => __('locations.governorates.giza'), 'slug' => 'giza', 'cities' => [
                ['id' => null, 'name' => __('locations.cities.dokki-mohandessin'), 'slug' => 'dokki-mohandessin', 'zones' => []],
                ['id' => null, 'name' => __('locations.cities.sheikh-zayed'), 'slug' => 'sheikh-zayed', 'zones' => []],
            ]],
            ['id' => null, 'name' => __('locations.governorates.menofia'), 'slug' => 'menofia', 'cities' => [
                ['id' => null, 'name' => __('locations.cities.shibin-el-kom'), 'slug' => 'shibin-el-kom', 'zones' => []],
                ['id' => null, 'name' => __('locations.cities.menouf'), 'slug' => 'menouf', 'zones' => []],
                ['id' => null, 'name' => __('locations.cities.tala'), 'slug' => 'tala', 'zones' => []],
            ]],
        ];
    }

    $selectedGovernorateId = $selectedGovernorateId ?? session('quickman_governorate_id');
    $selectedCityId = $selectedCityId ?? session('quickman_city_id');
    $selectedZoneId = $selectedZoneId ?? session('quickman_delivery_zone_id');
    $prefix = $prefix ?? 'main';
    $compact = $compact ?? false;
    $showHeading = $showHeading ?? true;

    $initialGovernorate = collect($locationTree)->firstWhere('id', (int) $selectedGovernorateId) ?? collect($locationTree)->first();
    $initialCities = collect($initialGovernorate['cities'] ?? []);
    $initialCity = $initialCities->firstWhere('id', (int) $selectedCityId) ?? $initialCities->first();
    $initialZones = collect($initialCity['zones'] ?? []);
@endphp

<form action="{{ route('location.set') }}" method="POST" class="location-picker {{ $compact ? 'location-picker-compact' : '' }}" data-location-form
    data-location-any-area="{{ __('store/partials/location-picker.js_any_area') }}"
    data-location-areas-one="{{ __('store/partials/location-picker.js_areas_one') }}"
    data-location-areas-many="{{ __('store/partials/location-picker.js_areas_many') }}"
    data-location-configuring="{{ __('store/partials/location-picker.js_configuring') }}"
    data-location-your-area="{{ __('store/partials/location-picker.js_your_area') }}">
    @csrf
    @if($showHeading)
        <div class="location-picker-head">
            <span class="location-picker-icon"><x-icon name="map-pin" :size="20" /></span>
            <div>
                <strong>{{ __('store/partials/location-picker.heading') }}</strong>
                <span>{{ __('store/partials/location-picker.subtitle') }}</span>
            </div>
        </div>
    @endif

    <div class="location-grid">
        <div class="form-group">
            <label class="form-label" for="{{ $prefix }}-governorate">{{ __('store/partials/location-picker.governorate') }}</label>
            <select id="{{ $prefix }}-governorate" name="governorate_id" class="form-control" data-location-governorate>
                @foreach($locationTree as $governorate)
                    <option value="{{ $governorate['id'] ?? '' }}" @selected((string) ($selectedGovernorateId ?? $initialGovernorate['id'] ?? '') === (string) ($governorate['id'] ?? ''))>
                        {{ $governorate['name'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label" for="{{ $prefix }}-city">{{ __('store/partials/location-picker.city') }}</label>
            <select id="{{ $prefix }}-city" name="city_id" class="form-control" data-location-city>
                @foreach($initialCities as $city)
                    <option value="{{ $city['id'] ?? '' }}" @selected((string) ($selectedCityId ?? $initialCity['id'] ?? '') === (string) ($city['id'] ?? ''))>
                        {{ $city['name'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label" for="{{ $prefix }}-zone">{{ __('store/partials/location-picker.delivery_area') }}</label>
            <select id="{{ $prefix }}-zone" name="delivery_zone_id" class="form-control" data-location-zone>
                <option value="">{{ __('store/partials/location-picker.any_area') }}</option>
                @foreach($initialZones as $zone)
                    <option value="{{ $zone['id'] }}" @selected((string) $selectedZoneId === (string) $zone['id'])>
                        {{ $zone['name'] }} · {{ $zone['eta'] ?? '' }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="location-picker-actions">
        <button type="submit" class="btn btn-primary btn-sm">
            <x-icon name="map-pin" :size="14" /> {{ __('store/partials/location-picker.apply') }}
        </button>
        <span class="location-picker-hint" data-location-hint>
            @if($isFallbackTree)
                {{ __('store/partials/location-picker.fallback_hint') }}
            @else
                {{ __('store/partials/location-picker.default_hint') }}
            @endif
        </span>
    </div>

    <script type="application/json" data-location-tree>@json($locationTree)</script>
</form>
