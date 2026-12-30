@extends('layouts.store')
@section('title', __('auth/forgot-password.title'))

@section('content')
    <div class="auth-shell">
        <aside class="auth-side">
            <div class="auth-side-content">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark"><img src="{{ asset('assets/images/quickman-mark.svg') }}" alt=""></span>
                    <span>Quick<em style="color: #f5c577;">Man</em></span>
                </a>
                <h2>{{ __('auth/forgot-password.side_heading') }}</h2>
                <p>{{ __('auth/forgot-password.side_intro') }}</p>
                <ul class="auth-points">
                    <li><x-icon name="check" :size="15" /> {{ __('auth/forgot-password.point_1') }}</li>
                    <li><x-icon name="check" :size="15" /> {{ __('auth/forgot-password.point_2') }}</li>
                    <li><x-icon name="check" :size="15" /> {{ __('auth/forgot-password.point_3') }}</li>
                </ul>
            </div>
            <div class="auth-photos" aria-hidden="true">
                <img src="{{ asset('assets/products/french-butter-croissants.jpg') }}" alt="">
                <img src="{{ asset('assets/products/whole-farm-fresh-milk.jpg') }}" alt="">
            </div>
        </aside>

        <div class="auth-panel">
            <span class="eyebrow">{{ __('auth/forgot-password.eyebrow') }}</span>
            <h1 class="auth-title">{{ __('auth/forgot-password.heading') }}</h1>
            <p class="auth-subtitle">{{ __('auth/forgot-password.subtitle') }}</p>

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">{{ __('auth/forgot-password.email_label') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="form-control" placeholder="{{ __('auth/forgot-password.email_placeholder') }}">
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">{{ __('auth/forgot-password.send_reset_link') }}</button>
            </form>

            <p class="auth-footer">
                {{ __('auth/forgot-password.remembered') }} <a href="{{ route('login') }}">{{ __('auth/forgot-password.back_to_sign_in') }}</a>
            </p>
        </div>
    </div>
@endsection
