@extends('layouts.store')
@section('title', 'Create an account — QuickMan')

@section('content')
    <div class="auth-shell">
        <aside class="auth-side">
            <div class="auth-side-content">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark"><img src="{{ asset('assets/images/quickman-mark.svg') }}" alt=""></span>
                    <span>Quick<em style="color: #f5c577;">Man</em></span>
                </a>
                <h2>Fresh groceries from your neighborhood hub.</h2>
                <p>Create an account to save addresses, track orders, and collect QuickWallet cashback.</p>
                <ul class="auth-points">
                    <li><x-icon name="check" :size="15" /> Welcome credit on your first order</li>
                    <li><x-icon name="check" :size="15" /> Faster checkout with saved addresses</li>
                    <li><x-icon name="check" :size="15" /> One-tap reorder from past carts</li>
                </ul>
            </div>
            <div class="auth-photos" aria-hidden="true">
                <img src="{{ asset('assets/products/hass-avocados-ripe.jpg') }}" alt="">
                <img src="{{ asset('assets/products/whole-farm-fresh-milk.jpg') }}" alt="">
            </div>
        </aside>

        <div class="auth-panel">
            <h1 class="auth-title">Create your account</h1>
            <p class="auth-subtitle">It takes less than a minute.</p>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="name">Full name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="form-control">
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="form-control">
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">Mobile number</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="01012345678" required autocomplete="tel" class="form-control">
                    @error('phone')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" class="form-control">
                        @error('password')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Confirm password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">Create account</button>
            </form>

            <p class="auth-footer">
                Already have an account? <a href="{{ route('login') }}">Sign in</a>
            </p>
            <p class="auth-footer" style="margin-top: 10px;">
                We will email you a verification link after sign up.
            </p>
        </div>
    </div>
@endsection
