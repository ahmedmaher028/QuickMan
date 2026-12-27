@extends('layouts.store')
@section('title', 'Sign in — QuickMan')

@section('content')
    <div class="auth-shell">
        <aside class="auth-side">
            <div class="auth-side-content">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark"><img src="{{ asset('assets/images/quickman-mark.svg') }}" alt=""></span>
                    <span>Quick<em style="color: #f5c577;">Man</em></span>
                </a>
                <h2>Your weekly shop, one tap away.</h2>
                <p>Track orders, reorder saved carts, and check your QuickWallet balance.</p>
                <ul class="auth-points">
                    <li><x-icon name="check" :size="15" /> Delivery from your nearest hub</li>
                    <li><x-icon name="check" :size="15" /> Saved addresses and payment details</li>
                    <li><x-icon name="check" :size="15" /> QuickWallet cashback on every order</li>
                </ul>
            </div>
            <div class="auth-photos" aria-hidden="true">
                <img src="{{ asset('assets/products/french-butter-croissants.jpg') }}" alt="">
                <img src="{{ asset('assets/products/ismailia-sweet-strawberries.jpg') }}" alt="">
            </div>
        </aside>

        <div class="auth-panel">
            <h1 class="auth-title">Welcome back</h1>
            <p class="auth-subtitle">Sign in to continue to your account.</p>

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="form-control">
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                        <label class="form-label" for="password" style="margin-bottom: 0;">Password</label>
                        <a href="{{ route('password.request') }}" style="font-size: 12px; font-weight: 700; color: var(--qm-green-dark);">Forgot password?</a>
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password" class="form-control" style="margin-top: 6px;">
                    @error('password')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <label class="checkbox-row">
                    <input type="checkbox" name="remember" value="1"> Keep me signed in
                </label>

                <button type="submit" class="btn btn-primary btn-lg btn-block">Sign in</button>
            </form>

            <div class="demo-box">
                <strong>Demo accounts</strong> (password: <code>password</code>)<br>
                Customer: <code>customer@quickman.eg</code><br>
                Store partner: <code>store@quickman.eg</code><br>
                Rider: <code>rider1@quickman.eg</code><br>
                Admin console: <a href="{{ route('admin.login') }}" style="color: var(--qm-green-dark); font-weight: 700;">Open admin sign in</a> (<code>admin@quickman.eg</code>)
            </div>

            <p class="auth-footer">
                New to QuickMan? <a href="{{ route('register') }}">Create an account</a>
            </p>
            <p class="auth-footer" style="margin-top: 10px;">
                Want to partner with us? <a href="{{ route('join.store') }}">Sell on QuickMan</a> · <a href="{{ route('join.rider') }}">Ride with QuickMan</a>
            </p>
        </div>
    </div>
@endsection
