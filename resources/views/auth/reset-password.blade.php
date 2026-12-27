@extends('layouts.store')
@section('title', 'Choose a new password — QuickMan')

@section('content')
    <div class="auth-shell">
        <aside class="auth-side">
            <div class="auth-side-content">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark"><img src="{{ asset('assets/images/quickman-mark.svg') }}" alt=""></span>
                    <span>Quick<em style="color: #f5c577;">Man</em></span>
                </a>
                <h2>Choose a fresh password.</h2>
                <p>Pick something strong and unique so your QuickMan account stays protected.</p>
                <ul class="auth-points">
                    <li><x-icon name="check" :size="15" /> At least 8 characters</li>
                    <li><x-icon name="check" :size="15" /> Mix letters and numbers</li>
                    <li><x-icon name="check" :size="15" /> Never share it with anyone</li>
                </ul>
            </div>
            <div class="auth-photos" aria-hidden="true">
                <img src="{{ asset('assets/products/hass-avocados-ripe.jpg') }}" alt="">
                <img src="{{ asset('assets/products/ethiopian-yirgacheffe-beans.jpg') }}" alt="">
            </div>
        </aside>

        <div class="auth-panel">
            <span class="eyebrow">Account recovery</span>
            <h1 class="auth-title">Set a new password</h1>
            <p class="auth-subtitle">Enter your email and choose a new password.</p>

            <form method="POST" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-group">
                    <label class="form-label" for="email">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email" class="form-control">
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">New password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" class="form-control">
                    @error('password')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirm new password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">Reset password</button>
            </form>

            <p class="auth-footer">
                <a href="{{ route('login') }}">Back to sign in</a>
            </p>
        </div>
    </div>
@endsection
