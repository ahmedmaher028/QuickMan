@extends('layouts.store')
@section('title', __('auth/verify-email.title'))

@section('content')
    <div class="auth-shell">
        <aside class="auth-side">
            <div class="auth-side-content">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark"><img src="{{ asset('assets/images/quickman-mark.svg') }}" alt=""></span>
                    <span>Quick<em style="color: #f5c577;">Man</em></span>
                </a>
                <h2>{{ __('auth/verify-email.side_heading') }}</h2>
                <p>{{ __('auth/verify-email.side_intro') }}</p>
                <ul class="auth-points">
                    <li><x-icon name="check" :size="15" /> {{ __('auth/verify-email.point_1') }}</li>
                    <li><x-icon name="check" :size="15" /> {{ __('auth/verify-email.point_2') }}</li>
                    <li><x-icon name="check" :size="15" /> {{ __('auth/verify-email.point_3') }}</li>
                </ul>
            </div>
            <div class="auth-photos" aria-hidden="true">
                <img src="{{ asset('assets/products/country-sourdough-boule.jpg') }}" alt="">
                <img src="{{ asset('assets/products/ismailia-sweet-strawberries.jpg') }}" alt="">
            </div>
        </aside>

        <div class="auth-panel">
            <span class="eyebrow">{{ __('auth/verify-email.eyebrow') }}</span>
            <h1 class="auth-title">{{ __('auth/verify-email.heading') }}</h1>
            <p class="auth-subtitle">
                {{ __('auth/verify-email.subtitle_before') }} <strong>{{ auth()->user()?->email }}</strong>.
                {{ __('auth/verify-email.subtitle_after') }}
            </p>

            <div class="panel" style="padding: 16px; margin-bottom: 18px; background: var(--qm-cream); box-shadow: none;">
                <p style="font-size: 13px; color: var(--qm-ink-soft); margin: 0;">
                    {{ __('auth/verify-email.didnt_get') }}
                </p>
            </div>

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary btn-lg btn-block">
                    <x-icon name="mail" :size="17" /> {{ __('auth/verify-email.resend') }}
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" style="margin-top: 10px;">
                @csrf
                <button type="submit" class="btn btn-outline btn-block">{{ __('auth/verify-email.sign_out') }}</button>
            </form>

            <p class="auth-footer">
                {{ __('auth/verify-email.need_help') }} <a href="{{ route('home') }}">{{ __('auth/verify-email.back_to_storefront') }}</a>
            </p>
        </div>
    </div>
@endsection
