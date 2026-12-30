@extends('layouts.store')
@section('title', __('auth/reset-password.title'))

@section('content')
    <div class="auth-shell">
        <aside class="auth-side">
            <div class="auth-side-content">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark"><img src="{{ asset('assets/images/quickman-mark.svg') }}" alt=""></span>
                    <span>Quick<em style="color: #f5c577;">Man</em></span>
                </a>
                <h2>{{ __('auth/reset-password.side_heading') }}</h2>
                <p>{{ __('auth/reset-password.side_intro') }}</p>
                <ul class="auth-points">
                    <li><x-icon name="check" :size="15" /> {{ __('auth/reset-password.point_1') }}</li>
                    <li><x-icon name="check" :size="15" /> {{ __('auth/reset-password.point_2') }}</li>
                    <li><x-icon name="check" :size="15" /> {{ __('auth/reset-password.point_3') }}</li>
                </ul>
            </div>
            <div class="auth-photos" aria-hidden="true">
                <img src="{{ asset('assets/products/hass-avocados-ripe.jpg') }}" alt="">
                <img src="{{ asset('assets/products/ethiopian-yirgacheffe-beans.jpg') }}" alt="">
            </div>
        </aside>

        <div class="auth-panel">
            <span class="eyebrow">{{ __('auth/reset-password.eyebrow') }}</span>
            <h1 class="auth-title">{{ __('auth/reset-password.heading') }}</h1>
            <p class="auth-subtitle">{{ __('auth/reset-password.subtitle') }}</p>

            <form method="POST" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-group">
                    <label class="form-label" for="email">{{ __('auth/reset-password.email_label') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email" class="form-control">
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">{{ __('auth/reset-password.new_password') }}</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" class="form-control">
                    @error('password')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">{{ __('auth/reset-password.confirm_new_password') }}</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">{{ __('auth/reset-password.submit') }}</button>
            </form>

            <p class="auth-footer">
                <a href="{{ route('login') }}">{{ __('auth/reset-password.back_to_sign_in') }}</a>
            </p>
        </div>
    </div>
@endsection
