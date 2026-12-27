@extends('layouts.store')
@section('title', 'Ride with QuickMan — Join as a rider')

@section('content')
    <section class="join-hero join-hero-rider">
        <div>
            <span class="eyebrow" style="color: #ffd9a8;">QuickMan Rider</span>
            <h1>Earn on your schedule. Deliver with QuickMan.</h1>
            <p>Apply to join our rider network. Once approved, you will be assigned delivery zones and can claim nearby orders, update delivery status and track your completed trips.</p>
            <div class="join-hero-points">
                <span><x-icon name="check" :size="15" /> Choose your vehicle</span>
                <span><x-icon name="check" :size="15" /> Assigned neighborhood zones</span>
                <span><x-icon name="check" :size="15" /> Keep 100% of customer tips</span>
            </div>
        </div>
        <div class="join-hero-card">
            <strong>Rider requirements</strong>
            <ol class="join-steps">
                <li><span>1</span> Valid mobile number &amp; email</li>
                <li><span>2</span> Motorcycle, scooter, bicycle or car</li>
                <li><span>3</span> Operations approval to activate</li>
            </ol>
        </div>
    </section>

    <div class="join-layout">
        <section class="panel card join-form-card">
            <h2 class="card-title">Rider application</h2>
            <p style="color: var(--qm-muted); font-size: 13.5px; margin-bottom: 18px;">Tell us about yourself and your vehicle. Our operations team reviews every application.</p>

            <form method="POST" action="{{ route('join.rider.submit') }}">
                @csrf

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="name">Full name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" class="form-control">
                        @error('name')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="phone">Mobile number</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required placeholder="01012345678" class="form-control">
                        @error('phone')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="form-control">
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="vehicle_type">Vehicle type</label>
                        <select id="vehicle_type" name="vehicle_type" required class="form-control">
                            @foreach(['motorcycle' => 'Motorcycle', 'scooter' => 'Scooter', 'bicycle' => 'Bicycle', 'car' => 'Car'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('vehicle_type', 'motorcycle') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('vehicle_type')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="vehicle_plate">Vehicle plate number</label>
                        <input id="vehicle_plate" type="text" name="vehicle_plate" value="{{ old('vehicle_plate') }}" required class="form-control" placeholder="e.g. 1234 ABC">
                        @error('vehicle_plate')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="city">Preferred area / city <span style="color: var(--qm-muted); font-weight: 500;">(optional)</span></label>
                    <input id="city" type="text" name="city" value="{{ old('city') }}" list="rider-city-options" class="form-control" placeholder="e.g. Maadi, Cairo">
                    <datalist id="rider-city-options">
                        @foreach($governorates ?? [] as $governorate)
                            @foreach($governorate->cities as $city)
                                <option value="{{ $city->name }}, {{ $governorate->name }}"></option>
                            @endforeach
                        @endforeach
                    </datalist>
                    @error('city')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="notes">Notes for operations <span style="color: var(--qm-muted); font-weight: 500;">(optional)</span></label>
                    <textarea id="notes" name="notes" rows="3" class="form-control" placeholder="Availability, experience, or anything else we should know">{{ old('notes') }}</textarea>
                    @error('notes')<span class="form-error">{{ $message }}</span>@enderror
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

                <button type="submit" class="btn btn-primary btn-lg btn-block">Submit rider application</button>
                <p class="secure-note"><x-icon name="shield" :size="14" /> We'll email you once operations reviews and activates your rider account.</p>
            </form>
        </section>

        <aside class="join-side">
            <section class="panel card">
                <h3 class="card-title">Delivery zones</h3>
                @if(isset($zones) && $zones->isNotEmpty())
                    <div class="join-zone-list">
                        @foreach($zones as $zone)
                            <div class="join-zone-row">
                                <strong>{{ $zone->name }}</strong>
                                <span>{{ $zone->city }} · {{ $zone->hub_name }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p style="color: var(--qm-muted); font-size: 13px;">Delivery zones will be shared by operations after approval.</p>
                @endif
            </section>
            <section class="panel card" style="margin-top: 16px;">
                <h3 class="card-title">Your rider dashboard</h3>
                <ul class="join-benefits">
                    <li><x-icon name="truck" :size="18" /> Available deliveries in your assigned zones</li>
                    <li><x-icon name="map-pin" :size="18" /> Customer address and hub pickup details</li>
                    <li><x-icon name="check" :size="18" /> Update: out for delivery, near you, delivered</li>
                    <li><x-icon name="wallet" :size="18" /> Track delivered trips and tips earned</li>
                </ul>
            </section>
            <section class="panel card" style="margin-top: 16px;">
                <h3 class="card-title">Own a store or restaurant?</h3>
                <p style="color: var(--qm-muted); font-size: 13px; margin-bottom: 12px;">Join the marketplace as a partner.</p>
                <a href="{{ route('join.store') }}" class="btn btn-outline btn-block">Join as a store</a>
            </section>
        </aside>
    </div>
@endsection
