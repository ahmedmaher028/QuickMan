@extends('layouts.store')
@section('title', 'Verify your email — QuickMan')

@section('content')
    <div class="auth-shell">
        <aside class="auth-side">
            <div class="auth-side-content">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark"><img src="{{ asset('assets/images/quickman-mark.svg') }}" alt=""></span>
                    <span>Quick<em style="color: #f5c577;">Man</em></span>
                </a>
                <h2>One quick step to unlock your account.</h2>
                <p>We sent a verification link to your inbox. Verify your email to start checking out, saving addresses and tracking orders.</p>
                <ul class="auth-points">
                    <li><x-icon name="check" :size="15" /> Protected checkout &amp; order history</li>
                    <li><x-icon name="check" :size="15" /> Faster delivery updates</li>
                    <li><x-icon name="check" :size="15" /> Subscription plans and QuickPass perks</li>
                </ul>
            </div>
            <div class="auth-photos" aria-hidden="true">
                <img src="{{ asset('assets/products/country-sourdough-boule.jpg') }}" alt="">
                <img src="{{ asset('assets/products/ismailia-sweet-strawberries.jpg') }}" alt="">
            </div>
        </aside>

        <div class="auth-panel">
            <span class="eyebrow">Email verification</span>
            <h1 class="auth-title">Check your inbox</h1>
            <p class="auth-subtitle">
                We sent a verification link to <strong>{{ auth()->user()?->email }}</strong>.
                Click the link in the email to verify your address and continue to QuickMan.
            </p>

            <div class="panel" style="padding: 16px; margin-bottom: 18px; background: var(--qm-cream); box-shadow: none;">
                <p style="font-size: 13px; color: var(--qm-ink-soft); margin: 0;">
                    Didn't get the email? Check your spam folder or resend it below. The link expires after 60 minutes.
                </p>
            </div>

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary btn-lg btn-block">
                    <x-icon name="mail" :size="17" /> Resend verification email
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" style="margin-top: 10px;">
                @csrf
                <button type="submit" class="btn btn-outline btn-block">Sign out</button>
            </form>

            <p class="auth-footer">
                Need help? <a href="{{ route('home') }}">Back to storefront</a>
            </p>
        </div>
    </div>
@endsection
