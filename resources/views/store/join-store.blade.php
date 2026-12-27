@extends('layouts.store')
@section('title', 'Sell on QuickMan — Join as a store or restaurant')

@section('content')
    <section class="join-hero">
        <div>
            <span class="eyebrow" style="color: #f5c577;">QuickMan Marketplace</span>
            <h1>Bring your store or restaurant to QuickMan.</h1>
            <p>Join Egypt's neighborhood delivery marketplace. Get a dedicated storefront, partner dashboard for catalog and orders, and access to customers across Cairo, Alexandria, Giza and Menofia.</p>
            <div class="join-hero-points">
                <span><x-icon name="check" :size="15" /> Dedicated partner dashboard</span>
                <span><x-icon name="check" :size="15" /> Manage products &amp; order status</span>
                <span><x-icon name="check" :size="15" /> Weekly payouts &amp; growth tools</span>
            </div>
        </div>
        <div class="join-hero-card">
            <strong>How onboarding works</strong>
            <ol class="join-steps">
                <li><span>1</span> Submit your store application</li>
                <li><span>2</span> Our marketplace team reviews it</li>
                <li><span>3</span> Get approved and start selling</li>
            </ol>
        </div>
    </section>

    <div class="join-layout">
        <section class="panel card join-form-card">
            <h2 class="card-title">Store application</h2>
            <p style="color: var(--qm-muted); font-size: 13.5px; margin-bottom: 18px;">Create your owner account and tell us about your business.</p>

            <form method="POST" action="{{ route('join.store.submit') }}">
                @csrf

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="store_name">Store / restaurant name</label>
                        <input id="store_name" type="text" name="store_name" value="{{ old('store_name') }}" required class="form-control" placeholder="e.g. Nile Bites Bakery">
                        @error('store_name')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="store_type">Business type</label>
                        <select id="store_type" name="store_type" required class="form-control">
                            @foreach(['store' => 'Store', 'restaurant' => 'Restaurant', 'bakery' => 'Bakery', 'grocery' => 'Grocery store', 'pharmacy' => 'Pharmacy'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('store_type', 'store') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('store_type')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="name">Owner full name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" class="form-control">
                        @error('name')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="phone">Business phone</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required placeholder="01012345678" class="form-control">
                        @error('phone')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Business email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="form-control">
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="governorate_id">Governorate</label>
                        <select id="governorate_id" name="governorate_id" class="form-control">
                            <option value="">Choose governorate</option>
                            @foreach($governorates as $governorate)
                                <option value="{{ $governorate->id }}" @selected((int) old('governorate_id') === $governorate->id)>{{ $governorate->name }}</option>
                            @endforeach
                        </select>
                        @error('governorate_id')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="city">City / area</label>
                        <input id="city" type="text" name="city" value="{{ old('city') }}" required class="form-control" placeholder="e.g. Maadi, Cairo">
                        @error('city')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="address">Store address</label>
                    <input id="address" type="text" name="address" value="{{ old('address') }}" required class="form-control" placeholder="Street, building, landmark">
                    @error('address')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="tagline">Short tagline <span style="color: var(--qm-muted); font-weight: 500;">(optional)</span></label>
                    <input id="tagline" type="text" name="tagline" value="{{ old('tagline') }}" maxlength="220" class="form-control" placeholder="Freshly baked every morning">
                    @error('tagline')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">About your store <span style="color: var(--qm-muted); font-weight: 500;">(optional)</span></label>
                    <textarea id="description" name="description" rows="3" class="form-control" placeholder="Tell customers what makes your store special...">{{ old('description') }}</textarea>
                    @error('description')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="business_license">Business license / registration <span style="color: var(--qm-muted); font-weight: 500;">(optional)</span></label>
                    <input id="business_license" type="text" name="business_license" value="{{ old('business_license') }}" class="form-control" placeholder="License number or commercial register">
                    @error('business_license')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" class="form-control">
                        @error('password')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Confirm password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">Submit store application</button>
                <p class="secure-note"><x-icon name="shield" :size="14" /> You can sign in to your partner dashboard right away while we review your store.</p>
            </form>
        </section>

        <aside class="join-side">
            <section class="panel card">
                <h3 class="card-title">Why partner with QuickMan?</h3>
                <ul class="join-benefits">
                    <li><x-icon name="store" :size="18" /> Your own branded storefront &amp; catalog</li>
                    <li><x-icon name="clipboard" :size="18" /> Orders, statuses &amp; timeline in one dashboard</li>
                    <li><x-icon name="truck" :size="18" /> Rider dispatch and delivery zones managed for you</li>
                    <li><x-icon name="crown" :size="18" /> Subscription customers with recurring loyalty</li>
                    <li><x-icon name="sparkles" :size="18" /> Promotions, bundles and campaign placements</li>
                </ul>
            </section>
            <section class="panel card" style="margin-top: 16px;">
                <h3 class="card-title">Coverage</h3>
                <p style="color: var(--qm-muted); font-size: 13px; margin-bottom: 10px;">We are onboarding stores across Egypt:</p>
                <div class="governorate-pills">
                    @foreach(['Cairo', 'Alexandria', 'Giza', 'Menofia'] as $governorate)
                        <span class="governorate-pill"><x-icon name="map-pin" :size="13" /> {{ $governorate }}</span>
                    @endforeach
                </div>
            </section>
            <section class="panel card" style="margin-top: 16px;">
                <h3 class="card-title">Looking to deliver instead?</h3>
                <p style="color: var(--qm-muted); font-size: 13px; margin-bottom: 12px;">Flexible zones, clear order details and tips.</p>
                <a href="{{ route('join.rider') }}" class="btn btn-outline btn-block">Join as a rider</a>
            </section>
        </aside>
    </div>
@endsection
