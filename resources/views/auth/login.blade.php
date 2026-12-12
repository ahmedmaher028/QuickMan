@extends('layouts.store')
@section('title', 'Sign In — QuickMan')

@section('content')
    <div style="max-width:460px;margin:48px auto;" class="qm-card">
        <h1 style="font-size:28px;margin-bottom:6px;">Welcome back ⚡</h1>
        <p style="color:var(--qm-muted);margin:0 0 22px;">Sign in to track live deliveries and spend your QuickWallet balance.</p>

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="form-control" autofocus>
                @error('email')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" required class="form-control">
            </div>
            <label style="display:flex;align-items:center;gap:8px;font-size:13.5px;margin-bottom:18px;">
                <input type="checkbox" name="remember"> Keep me signed in
            </label>
            <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Sign In</button>
        </form>

        <div style="margin-top:18px;padding:12px;border-radius:12px;background:var(--qm-cream);font-size:12.5px;color:var(--qm-ink-soft);">
            <strong>Demo Accounts (password: <code>password</code>):</strong><br>
            Admin: <code>admin@quickman.eg</code><br>
            Customer: <code>customer@quickman.eg</code>
        </div>

        <p style="text-align:center;font-size:14px;color:var(--qm-muted);margin:18px 0 0;">
            New to QuickMan? <a href="{{ route('register') }}" style="color:var(--qm-accent);font-weight:700;">Create free account (+EGP 50)</a>
        </p>
    </div>
@endsection
