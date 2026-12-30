@extends('layouts.store')
@section('title', __('store/join-store.title'))

@section('content')
    <section class="join-hero">
        <div>
            <span class="eyebrow" style="color: #f5c577;">{{ __('store/join-store.eyebrow') }}</span>
            <h1>{{ __('store/join-store.hero_title') }}</h1>
            <p>{{ __('store/join-store.hero_body') }}</p>
            <div class="join-hero-points">
                <span><x-icon name="check" :size="15" /> {{ __('store/join-store.point_dashboard') }}</span>
                <span><x-icon name="check" :size="15" /> {{ __('store/join-store.point_manage') }}</span>
                <span><x-icon name="check" :size="15" /> {{ __('store/join-store.point_payouts') }}</span>
            </div>
        </div>
        <div class="join-hero-card">
            <strong>{{ __('store/join-store.onboarding_title') }}</strong>
            <ol class="join-steps">
                <li><span>1</span> {{ __('store/join-store.step_submit') }}</li>
                <li><span>2</span> {{ __('store/join-store.step_review') }}</li>
                <li><span>3</span> {{ __('store/join-store.step_sell') }}</li>
            </ol>
        </div>
    </section>

    <div class="join-layout">
        <section class="panel card join-form-card">
            <h2 class="card-title">{{ __('store/join-store.application_title') }}</h2>
            <p style="color: var(--qm-muted); font-size: 13.5px; margin-bottom: 18px;">{{ __('store/join-store.application_subtitle') }}</p>

            <form method="POST" action="{{ route('join.store.submit') }}">
                @csrf

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="store_name">{{ __('store/join-store.store_name_label') }}</label>
                        <input id="store_name" type="text" name="store_name" value="{{ old('store_name') }}" required class="form-control" placeholder="{{ __('store/join-store.store_name_placeholder') }}">
                        @error('store_name')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="store_type">{{ __('store/join-store.business_type_label') }}</label>
                        <select id="store_type" name="store_type" required class="form-control">
                            @foreach(['store' => __('store/join-store.option_store'), 'restaurant' => __('store/join-store.option_restaurant'), 'bakery' => __('store/join-store.option_bakery'), 'grocery' => __('store/join-store.option_grocery'), 'pharmacy' => __('store/join-store.option_pharmacy')] as $value => $label)
                                <option value="{{ $value }}" @selected(old('store_type', 'store') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('store_type')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="name">{{ __('store/join-store.owner_name_label') }}</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" class="form-control">
                        @error('name')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="phone">{{ __('store/join-store.phone_label') }}</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required placeholder="01012345678" class="form-control">
                        @error('phone')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">{{ __('store/join-store.email_label') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="form-control">
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="governorate_id">{{ __('store/join-store.governorate_label') }}</label>
                        <select id="governorate_id" name="governorate_id" class="form-control">
                            <option value="">{{ __('store/join-store.choose_governorate') }}</option>
                            @foreach($governorates as $governorate)
                                <option value="{{ $governorate->id }}" @selected((int) old('governorate_id') === $governorate->id)>{{ $governorate->displayName() }}</option>
                            @endforeach
                        </select>
                        @error('governorate_id')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="city">{{ __('store/join-store.city_label') }}</label>
                        <input id="city" type="text" name="city" value="{{ old('city') }}" required class="form-control" placeholder="{{ __('store/join-store.city_placeholder') }}">
                        @error('city')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="address">{{ __('store/join-store.address_label') }}</label>
                    <input id="address" type="text" name="address" value="{{ old('address') }}" required class="form-control" placeholder="{{ __('store/join-store.address_placeholder') }}">
                    @error('address')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="tagline">{{ __('store/join-store.tagline_label') }} <span style="color: var(--qm-muted); font-weight: 500;">{{ __('store/join-store.optional') }}</span></label>
                    <input id="tagline" type="text" name="tagline" value="{{ old('tagline') }}" maxlength="220" class="form-control" placeholder="{{ __('store/join-store.tagline_placeholder') }}">
                    @error('tagline')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">{{ __('store/join-store.description_label') }} <span style="color: var(--qm-muted); font-weight: 500;">{{ __('store/join-store.optional') }}</span></label>
                    <textarea id="description" name="description" rows="3" class="form-control" placeholder="{{ __('store/join-store.description_placeholder') }}">{{ old('description') }}</textarea>
                    @error('description')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="business_license">{{ __('store/join-store.license_label') }} <span style="color: var(--qm-muted); font-weight: 500;">{{ __('store/join-store.optional') }}</span></label>
                    <input id="business_license" type="text" name="business_license" value="{{ old('business_license') }}" class="form-control" placeholder="{{ __('store/join-store.license_placeholder') }}">
                    @error('business_license')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="password">{{ __('store/join-store.password_label') }}</label>
                        <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" class="form-control">
                        @error('password')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">{{ __('store/join-store.password_confirmation_label') }}</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">{{ __('store/join-store.submit') }}</button>
                <p class="secure-note"><x-icon name="shield" :size="14" /> {{ __('store/join-store.secure_note') }}</p>
            </form>
        </section>

        <aside class="join-side">
            <section class="panel card">
                <h3 class="card-title">{{ __('store/join-store.why_title') }}</h3>
                <ul class="join-benefits">
                    <li><x-icon name="store" :size="18" /> {{ __('store/join-store.benefit_storefront') }}</li>
                    <li><x-icon name="clipboard" :size="18" /> {{ __('store/join-store.benefit_orders') }}</li>
                    <li><x-icon name="truck" :size="18" /> {{ __('store/join-store.benefit_dispatch') }}</li>
                    <li><x-icon name="crown" :size="18" /> {{ __('store/join-store.benefit_subscriptions') }}</li>
                    <li><x-icon name="sparkles" :size="18" /> {{ __('store/join-store.benefit_promotions') }}</li>
                </ul>
            </section>
            <section class="panel card" style="margin-top: 16px;">
                <h3 class="card-title">{{ __('store/join-store.coverage_title') }}</h3>
                <p style="color: var(--qm-muted); font-size: 13px; margin-bottom: 10px;">{{ __('store/join-store.coverage_body') }}</p>
                <div class="governorate-pills">
                    @foreach([__('store/join-store.governorate_cairo'), __('store/join-store.governorate_alexandria'), __('store/join-store.governorate_giza'), __('store/join-store.governorate_menofia')] as $governorate)
                        <span class="governorate-pill"><x-icon name="map-pin" :size="13" /> {{ $governorate }}</span>
                    @endforeach
                </div>
            </section>
            <section class="panel card" style="margin-top: 16px;">
                <h3 class="card-title">{{ __('store/join-store.deliver_title') }}</h3>
                <p style="color: var(--qm-muted); font-size: 13px; margin-bottom: 12px;">{{ __('store/join-store.deliver_body') }}</p>
                <a href="{{ route('join.rider') }}" class="btn btn-outline btn-block">{{ __('store/join-store.join_rider') }}</a>
            </section>
        </aside>
    </div>
@endsection
