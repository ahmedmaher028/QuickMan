@php
    $locationTree = $locationData ?? [];
    $isFallbackTree = empty($locationTree);

    if ($isFallbackTree) {
        $locationTree = [
            ['id' => null, 'name' => 'Cairo', 'slug' => 'cairo', 'cities' => [
                ['id' => null, 'name' => 'Maadi', 'slug' => 'maadi', 'zones' => []],
                ['id' => null, 'name' => 'Zamalek', 'slug' => 'zamalek', 'zones' => []],
                ['id' => null, 'name' => 'New Cairo', 'slug' => 'new-cairo', 'zones' => []],
                ['id' => null, 'name' => 'Heliopolis', 'slug' => 'heliopolis', 'zones' => []],
                ['id' => null, 'name' => 'Nasr City', 'slug' => 'nasr-city', 'zones' => []],
            ]],
            ['id' => null, 'name' => 'Alexandria', 'slug' => 'alexandria', 'cities' => [
                ['id' => null, 'name' => 'Smouha', 'slug' => 'smouha', 'zones' => []],
                ['id' => null, 'name' => 'Sidi Gaber', 'slug' => 'sidi-gaber', 'zones' => []],
                ['id' => null, 'name' => 'Stanley', 'slug' => 'stanley', 'zones' => []],
            ]],
            ['id' => null, 'name' => 'Giza', 'slug' => 'giza', 'cities' => [
                ['id' => null, 'name' => 'Dokki & Mohandessin', 'slug' => 'dokki-mohandessin', 'zones' => []],
                ['id' => null, 'name' => 'Sheikh Zayed', 'slug' => 'sheikh-zayed', 'zones' => []],
            ]],
            ['id' => null, 'name' => 'Menofia', 'slug' => 'menofia', 'cities' => [
                ['id' => null, 'name' => 'Shibin El Kom', 'slug' => 'shibin-el-kom', 'zones' => []],
                ['id' => null, 'name' => 'Menouf', 'slug' => 'menouf', 'zones' => []],
                ['id' => null, 'name' => 'Tala', 'slug' => 'tala', 'zones' => []],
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

<form action="{{ route('location.set') }}" method="POST" class="location-picker {{ $compact ? 'location-picker-compact' : '' }}" data-location-form>
    @csrf
    @if($showHeading)
        <div class="location-picker-head">
            <span class="location-picker-icon"><x-icon name="map-pin" :size="20" /></span>
            <div>
                <strong>Deliver to your area</strong>
                <span>Choose your governorate, city and delivery zone.</span>
            </div>
        </div>
    @endif

    <div class="location-grid">
        <div class="form-group">
            <label class="form-label" for="{{ $prefix }}-governorate">Governorate</label>
            <select id="{{ $prefix }}-governorate" name="governorate_id" class="form-control" data-location-governorate>
                @foreach($locationTree as $governorate)
                    <option value="{{ $governorate['id'] ?? '' }}" @selected((string) ($selectedGovernorateId ?? $initialGovernorate['id'] ?? '') === (string) ($governorate['id'] ?? ''))>
                        {{ $governorate['name'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label" for="{{ $prefix }}-city">City</label>
            <select id="{{ $prefix }}-city" name="city_id" class="form-control" data-location-city>
                @foreach($initialCities as $city)
                    <option value="{{ $city['id'] ?? '' }}" @selected((string) ($selectedCityId ?? $initialCity['id'] ?? '') === (string) ($city['id'] ?? ''))>
                        {{ $city['name'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label" for="{{ $prefix }}-zone">Delivery area</label>
            <select id="{{ $prefix }}-zone" name="delivery_zone_id" class="form-control" data-location-zone>
                <option value="">Any available area</option>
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
            <x-icon name="map-pin" :size="14" /> Apply location
        </button>
        <span class="location-picker-hint" data-location-hint>
            @if($isFallbackTree)
                Coverage is being configured in your area.
            @else
                Deliveries update automatically for your selected hub.
            @endif
        </span>
    </div>

    <script type="application/json" data-location-tree>@json($locationTree)</script>
</form>
