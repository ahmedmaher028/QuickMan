@extends('layouts.store')
@section('title', __('store/join-rider.title'))

@section('content')
    <section class="join-hero join-hero-rider">
        <div>
            <span class="eyebrow" style="color: #ffd9a8;">{{ __('store/join-rider.eyebrow') }}</span>
            <h1>{{ __('store/join-rider.hero_title') }}</h1>
            <p>{{ __('store/join-rider.hero_body') }}</p>
            <div class="join-hero-points">
                <span><x-icon name="check" :size="15" /> {{ __('store/join-rider.point_vehicle') }}</span>
                <span><x-icon name="check" :size="15" /> {{ __('store/join-rider.point_zones') }}</span>
                <span><x-icon name="check" :size="15" /> {{ __('store/join-rider.point_tips') }}</span>
            </div>
        </div>
        <div class="join-hero-card">
            <strong>{{ __('store/join-rider.requirements_title') }}</strong>
            <ol class="join-steps">
                <li><span>1</span> {{ __('store/join-rider.requirement_contact') }}</li>
                <li><span>2</span> {{ __('store/join-rider.requirement_vehicle') }}</li>
                <li><span>3</span> {{ __('store/join-rider.requirement_approval') }}</li>
            </ol>
        </div>
    </section>

    <div class="join-layout">
        <section class="panel card join-form-card">
            <h2 class="card-title">{{ __('store/join-rider.application_title') }}</h2>
            <p style="color: var(--qm-muted); font-size: 13.5px; margin-bottom: 18px;">{{ __('store/join-rider.application_subtitle') }}</p>

            <form method="POST" action="{{ route('join.rider.submit') }}">
                @csrf

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="name">{{ __('store/join-rider.name_label') }}</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" class="form-control">
                        @error('name')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="phone">{{ __('store/join-rider.phone_label') }}</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required placeholder="01012345678" class="form-control">
                        @error('phone')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">{{ __('store/join-rider.email_label') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="form-control">
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="vehicle_type">{{ __('store/join-rider.vehicle_type_label') }}</label>
                        <select id="vehicle_type" name="vehicle_type" required class="form-control">
                            @foreach(['motorcycle' => __('store/join-rider.option_motorcycle'), 'scooter' => __('store/join-rider.option_scooter'), 'bicycle' => __('store/join-rider.option_bicycle'), 'car' => __('store/join-rider.option_car')] as $value => $label)
                                <option value="{{ $value }}" @selected(old('vehicle_type', 'motorcycle') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('vehicle_type')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="vehicle_plate">{{ __('store/join-rider.plate_label') }}</label>
                        <input id="vehicle_plate" type="text" name="vehicle_plate" value="{{ old('vehicle_plate') }}" required class="form-control" placeholder="{{ __('store/join-rider.plate_placeholder') }}">
                        @error('vehicle_plate')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="city">{{ __('store/join-rider.city_label') }} <span style="color: var(--qm-muted); font-weight: 500;">{{ __('store/join-rider.optional') }}</span></label>
                    <input id="city" type="text" name="city" value="{{ old('city') }}" list="rider-city-options" class="form-control" placeholder="{{ __('store/join-rider.city_placeholder') }}">
                    <datalist id="rider-city-options">
                        @foreach($governorates ?? [] as $governorate)
                            @foreach($governorate->cities as $city)
                                <option value="{{ $city->displayName() }}, {{ $governorate->displayName() }}"></option>
                            @endforeach
                        @endforeach
                    </datalist>
                    @error('city')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="notes">{{ __('store/join-rider.notes_label') }} <span style="color: var(--qm-muted); font-weight: 500;">{{ __('store/join-rider.optional') }}</span></label>
                    <textarea id="notes" name="notes" rows="3" class="form-control" placeholder="{{ __('store/join-rider.notes_placeholder') }}">{{ old('notes') }}</textarea>
                    @error('notes')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="password">{{ __('store/join-rider.password_label') }}</label>
                        <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" class="form-control">
                        @error('password')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">{{ __('store/join-rider.password_confirmation_label') }}</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">{{ __('store/join-rider.submit') }}</button>
                <p class="secure-note"><x-icon name="shield" :size="14" /> {{ __('store/join-rider.secure_note') }}</p>
            </form>
        </section>

        <aside class="join-side">
            <section class="panel card">
                <h3 class="card-title">{{ __('store/join-rider.zones_title') }}</h3>
                @if(isset($zones) && $zones->isNotEmpty())
                    <div class="join-zone-list">
                        @foreach($zones as $zone)
                            <div class="join-zone-row">
                                <strong>{{ $zone->displayName() }}</strong>
                                <span>{{ $zone->displayCity() }} · {{ $zone->displayHubName() }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p style="color: var(--qm-muted); font-size: 13px;">{{ __('store/join-rider.zones_empty') }}</p>
                @endif
            </section>
            <section class="panel card" style="margin-top: 16px;">
                <h3 class="card-title">{{ __('store/join-rider.dashboard_title') }}</h3>
                <ul class="join-benefits">
                    <li><x-icon name="truck" :size="18" /> {{ __('store/join-rider.benefit_available') }}</li>
                    <li><x-icon name="map-pin" :size="18" /> {{ __('store/join-rider.benefit_details') }}</li>
                    <li><x-icon name="check" :size="18" /> {{ __('store/join-rider.benefit_status') }}</li>
                    <li><x-icon name="wallet" :size="18" /> {{ __('store/join-rider.benefit_earnings') }}</li>
                </ul>
            </section>
            <section class="panel card" style="margin-top: 16px;">
                <h3 class="card-title">{{ __('store/join-rider.store_title') }}</h3>
                <p style="color: var(--qm-muted); font-size: 13px; margin-bottom: 12px;">{{ __('store/join-rider.store_body') }}</p>
                <a href="{{ route('join.store') }}" class="btn btn-outline btn-block">{{ __('store/join-rider.join_store') }}</a>
            </section>
        </aside>
    </div>
@endsection
