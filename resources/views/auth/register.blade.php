@extends('layouts.store')
@section('title', __('auth/register.title'))

@section('content')
    <div class="auth-shell">
        <aside class="auth-side">
            <div class="auth-side-content">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark"><img src="{{ asset('assets/images/quickman-mark.svg') }}" alt=""></span>
                    <span>Quick<em style="color: #f5c577;">Man</em></span>
                </a>
                <h2>{{ __('auth/register.side_heading') }}</h2>
                <p>{{ __('auth/register.side_intro') }}</p>
                <ul class="auth-points">
                    <li><x-icon name="check" :size="15" /> {{ __('auth/register.point_1') }}</li>
                    <li><x-icon name="check" :size="15" /> {{ __('auth/register.point_2') }}</li>
                    <li><x-icon name="check" :size="15" /> {{ __('auth/register.point_3') }}</li>
                </ul>
            </div>
            <div class="auth-photos" aria-hidden="true">
                <img src="{{ asset('assets/products/hass-avocados-ripe.jpg') }}" alt="">
                <img src="{{ asset('assets/products/whole-farm-fresh-milk.jpg') }}" alt="">
            </div>
        </aside>

        <div class="auth-panel">
            <h1 class="auth-title">{{ __('auth/register.heading') }}</h1>
            <p class="auth-subtitle">{{ __('auth/register.subtitle') }}</p>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="name">{{ __('auth/register.full_name') }}</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="form-control">
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">{{ __('auth/register.email_label') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="form-control">
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">{{ __('auth/register.phone_label') }}</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="{{ __('auth/register.phone_placeholder') }}" required autocomplete="tel" class="form-control">
                    @error('phone')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="password">{{ __('auth/register.password_label') }}</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" class="form-control">
                        @error('password')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">{{ __('auth/register.confirm_password') }}</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">{{ __('auth/register.submit') }}</button>
            </form>

            <p class="auth-footer">
                {{ __('auth/register.already_have') }} <a href="{{ route('login') }}">{{ __('auth/register.sign_in') }}</a>
            </p>
            <p class="auth-footer" style="margin-top: 10px;">
                {{ __('auth/register.verification_note') }}
            </p>
        </div>
    </div>
@endsection
