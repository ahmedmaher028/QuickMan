@extends('layouts.store')
@section('title', 'Join QuickMan — Get EGP 50 Welcome Credit')

@section('content')
    <div style="max-width:480px;margin:40px auto;" class="qm-card">
        <span class="badge badge-teal">🎁 EGP 50 Welcome Wallet Bonus</span>
        <h1 style="font-size:28px;margin:10px 0 6px;">Create your account</h1>
        <p style="color:var(--qm-muted);margin:0 0 22px;">Start ordering fresh groceries &amp; warm bakery in minutes.</p>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="form-control">
                @error('name')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="form-control">
                @error('email')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Egyptian Mobile Number</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="01012345678" required class="form-control">
                @error('phone')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="grid-2" style="gap:10px;">
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" required class="form-control">
                    @error('password')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="form-control">
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Create Account &amp; Claim EGP 50</button>
        </form>

        <p style="text-align:center;font-size:14px;color:var(--qm-muted);margin:18px 0 0;">
            Already have an account? <a href="{{ route('login') }}" style="color:var(--qm-accent);font-weight:700;">Sign in</a>
        </p>
    </div>
@endsection
