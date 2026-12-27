@extends('layouts.store')
@section('title', 'Forgot password — QuickMan')

@section('content')
    <div class="auth-shell">
        <aside class="auth-side">
            <div class="auth-side-content">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark"><img src="{{ asset('assets/images/quickman-mark.svg') }}" alt=""></span>
                    <span>Quick<em style="color: #f5c577;">Man</em></span>
                </a>
                <h2>Forgot your password? We have you covered.</h2>
                <p>Enter the email linked to your QuickMan account and we will send you a secure link to choose a new password.</p>
                <ul class="auth-points">
                    <li><x-icon name="check" :size="15" /> Secure one-time reset link</li>
                    <li><x-icon name="check" :size="15" /> Works for customers, stores and riders</li>
                    <li><x-icon name="check" :size="15" /> Your wallet and orders stay safe</li>
                </ul>
            </div>
            <div class="auth-photos" aria-hidden="true">
                <img src="{{ asset('assets/products/french-butter-croissants.jpg') }}" alt="">
                <img src="{{ asset('assets/products/whole-farm-fresh-milk.jpg') }}" alt="">
            </div>
        </aside>

        <div class="auth-panel">
            <span class="eyebrow">Account recovery</span>
            <h1 class="auth-title">Reset your password</h1>
            <p class="auth-subtitle">We will email you a password reset link.</p>

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="form-control" placeholder="you@example.com">
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">Send reset link</button>
            </form>

            <p class="auth-footer">
                Remembered it? <a href="{{ route('login') }}">Back to sign in</a>
            </p>
        </div>
    </div>
@endsection
