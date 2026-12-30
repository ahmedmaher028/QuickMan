@extends('layouts.store')
@section('title', __('auth/login.title'))

@section('content')
    <div class="auth-shell">
        <aside class="auth-side">
            <div class="auth-side-content">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark"><img src="{{ asset('assets/images/quickman-mark.svg') }}" alt=""></span>
                    <span>Quick<em style="color: #f5c577;">Man</em></span>
                </a>
                <h2>{{ __('auth/login.side_heading') }}</h2>
                <p>{{ __('auth/login.side_intro') }}</p>
                <ul class="auth-points">
                    <li><x-icon name="check" :size="15" /> {{ __('auth/login.point_1') }}</li>
                    <li><x-icon name="check" :size="15" /> {{ __('auth/login.point_2') }}</li>
                    <li><x-icon name="check" :size="15" /> {{ __('auth/login.point_3') }}</li>
                </ul>
            </div>
            <div class="auth-photos" aria-hidden="true">
                <img src="{{ asset('assets/products/french-butter-croissants.jpg') }}" alt="">
                <img src="{{ asset('assets/products/ismailia-sweet-strawberries.jpg') }}" alt="">
            </div>
        </aside>

        <div class="auth-panel">
            <h1 class="auth-title">{{ __('auth/login.welcome_back') }}</h1>
            <p class="auth-subtitle">{{ __('auth/login.subtitle') }}</p>

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">{{ __('auth/login.email_label') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="form-control">
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                        <label class="form-label" for="password" style="margin-bottom: 0;">{{ __('auth/login.password_label') }}</label>
                        <a href="{{ route('password.request') }}" style="font-size: 12px; font-weight: 700; color: var(--qm-green-dark);">{{ __('auth/login.forgot_password') }}</a>
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password" class="form-control" style="margin-top: 6px;">
                    @error('password')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <label class="checkbox-row">
                    <input type="checkbox" name="remember" value="1"> {{ __('auth/login.remember') }}
                </label>

                <button type="submit" class="btn btn-primary btn-lg btn-block">{{ __('auth/login.sign_in') }}</button>
            </form>

            <div class="demo-box">
                <strong>{{ __('auth/login.demo_accounts') }}</strong> ({{ __('auth/login.demo_password') }}: <code>password</code>)<br>
                {{ __('auth/login.customer') }} <code>customer@quickman.eg</code><br>
                {{ __('auth/login.store_partner') }} <code>store@quickman.eg</code><br>
                {{ __('auth/login.rider') }} <code>rider1@quickman.eg</code><br>
                {{ __('auth/login.admin_console') }} <a href="{{ route('admin.login') }}" style="color: var(--qm-green-dark); font-weight: 700;">{{ __('auth/login.open_admin_sign_in') }}</a> (<code>admin@quickman.eg</code>)
            </div>

            <p class="auth-footer">
                {{ __('auth/login.new_to_quickman') }} <a href="{{ route('register') }}">{{ __('auth/login.create_account') }}</a>
            </p>
            <p class="auth-footer" style="margin-top: 10px;">
                {{ __('auth/login.want_partner') }} <a href="{{ route('join.store') }}">{{ __('auth/login.sell_on_quickman') }}</a> · <a href="{{ route('join.rider') }}">{{ __('auth/login.ride_with_quickman') }}</a>
            </p>
        </div>
    </div>
@endsection
