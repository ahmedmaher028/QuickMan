@extends('layouts.admin-guest')
@section('title', __('auth/admin-login.title'))

@section('content')
    <span class="adm-auth-kicker">{{ __('auth/admin-login.kicker') }}</span>
    <h2 class="adm-auth-title">{{ __('auth/admin-login.heading') }}</h2>
    <p class="adm-auth-subtitle">{{ __('auth/admin-login.subtitle') }}</p>

    <form method="POST" action="{{ route('admin.login.attempt') }}">
        @csrf

        <div class="adm-field">
            <label class="adm-label" for="email">{{ __('auth/admin-login.email_label') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="adm-input">
            @error('email')<span class="adm-error">{{ $message }}</span>@enderror
        </div>

        <div class="adm-field">
            <label class="adm-label" for="password">{{ __('auth/admin-login.password_label') }}</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="adm-input">
            @error('password')<span class="adm-error">{{ $message }}</span>@enderror
        </div>

        <label class="adm-check adm-auth-remember">
            <input type="checkbox" name="remember" value="1"> {{ __('auth/admin-login.remember') }}
        </label>

        <button type="submit" class="adm-btn adm-btn-primary adm-btn-block adm-auth-submit">{{ __('auth/admin-login.submit') }}</button>
    </form>

    <div class="adm-auth-demo">
        <strong>{{ __('auth/admin-login.demo_accounts') }}</strong> ({{ __('auth/admin-login.demo_password') }}: <code class="adm-code">password</code>)<br>
        {{ __('auth/admin-login.super_admin') }} <code class="adm-code">admin@quickman.eg</code><br>
        {{ __('auth/admin-login.alexandria_admin') }} <code class="adm-code">alex.admin@quickman.eg</code>
    </div>

    <p class="adm-auth-alt">
        {{ __('auth/admin-login.looking_for_customer') }} <a href="{{ route('login') }}">{{ __('auth/admin-login.sign_in_here') }}</a>
    </p>
@endsection
