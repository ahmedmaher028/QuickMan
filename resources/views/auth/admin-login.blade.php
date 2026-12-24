@extends('layouts.admin-guest')
@section('title', 'Staff sign in')

@section('content')
    <span class="adm-auth-kicker">Staff access</span>
    <h2 class="adm-auth-title">Sign in to QuickMan Admin</h2>
    <p class="adm-auth-subtitle">Use your staff account to open the operations console.</p>

    <form method="POST" action="{{ route('admin.login.attempt') }}">
        @csrf

        <div class="adm-field">
            <label class="adm-label" for="email">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="adm-input">
            @error('email')<span class="adm-error">{{ $message }}</span>@enderror
        </div>

        <div class="adm-field">
            <label class="adm-label" for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="adm-input">
            @error('password')<span class="adm-error">{{ $message }}</span>@enderror
        </div>

        <label class="adm-check adm-auth-remember">
            <input type="checkbox" name="remember" value="1"> Keep me signed in
        </label>

        <button type="submit" class="adm-btn adm-btn-primary adm-btn-block adm-auth-submit">Sign in to admin</button>
    </form>

    <div class="adm-auth-demo">
        <strong>Demo staff accounts</strong> (password: <code class="adm-code">password</code>)<br>
        Super Admin: <code class="adm-code">admin@quickman.eg</code><br>
        Alexandria Admin: <code class="adm-code">alex.admin@quickman.eg</code>
    </div>

    <p class="adm-auth-alt">
        Looking for your customer account? <a href="{{ route('login') }}">Sign in here</a>
    </p>
@endsection
