<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'QuickMan — Your Neighborhood, Delivered at Lightning Speed')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/quickman.css') }}">
</head>
<body>
    @if(setting('announcement_bar_enabled', true))
        <div class="qm-announcement">
            ⚡ {!! e(setting('announcement_bar_text', 'Use code QUICK50 for EGP 50 off your first basket · Free delivery over EGP 450!')) !!}
        </div>
    @endif

    <header class="qm-header">
        <div class="container">
            <div class="qm-header-inner">
                <a href="{{ route('home') }}" class="qm-logo">
                    <span class="qm-logo-mark">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/></svg>
                    </span>
                    <span>Quick<span class="accent">Man</span></span>
                </a>

                <form action="{{ route('shop.index') }}" method="GET" class="qm-search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search sourdough, avocados, espresso, pharmacy...">
                </form>

                <div class="qm-nav-actions">
                    @if(isset($activeZones) && $activeZones->isNotEmpty())
                        <form action="{{ route('cart.zone.set') }}" method="POST" class="qm-zone-select">
                            @csrf
                            <span>Hub:</span>
                            <select name="delivery_zone_id" onchange="this.form.submit()" aria-label="Select delivery zone">
                                @foreach($activeZones as $zone)
                                    <option value="{{ $zone->id }}" @selected($currentCart?->delivery_zone_id === $zone->id)>
                                        {{ $zone->name }} ({{ $zone->eta_minutes }}m)
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    @endif

                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline btn-sm">Admin</a>
                        @endif
                        <a href="{{ route('account.index') }}" class="btn btn-outline btn-sm">{{ auth()->user()->name }}</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Sign in</a>
                    @endauth

                    <a href="{{ route('cart.index') }}" class="cart-pill">
                        <span>Basket</span>
                        <span class="cart-badge">{{ $cartCount ?? 0 }}</span>
                    </a>
                </div>
            </div>

            <nav class="qm-nav-strip" aria-label="Primary categories">
                <a href="{{ route('home') }}" class="qm-nav-link {{ active_route('home') }}">Home</a>
                <a href="{{ route('shop.index') }}" class="qm-nav-link {{ active_route('shop.index') }}">All Market</a>
                <a href="{{ route('deals.index') }}" class="qm-nav-link highlight {{ active_route('deals.index') }}">🔥 QuickDrops</a>
                <a href="{{ route('bundles.index') }}" class="qm-nav-link {{ active_route('bundles.index') }}">Bundles</a>
                @foreach($navCategories ?? [] as $navCat)
                    <a href="{{ route('categories.show', $navCat) }}" class="qm-nav-link {{ request()->route('category')?->id === $navCat->id ? 'is-active' : '' }}">
                        {{ $navCat->name }}
                    </a>
                @endforeach
            </nav>
        </div>
    </header>

    <main class="container">
        @if(session('success'))
            <div class="qm-alert qm-alert-success" data-autodismiss>
                <span>✓ {{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:18px;cursor:pointer;color:inherit;">×</button>
            </div>
        @endif

        @if(session('error'))
            <div class="qm-alert qm-alert-error" data-autodismiss>
                <span>! {{ session('error') }}</span>
                <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:18px;cursor:pointer;color:inherit;">×</button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="qm-footer">
        <div class="container">
            <div class="qm-footer-grid">
                <div>
                    <div class="qm-logo" style="color:#fff;margin-bottom:12px;">
                        <span class="qm-logo-mark">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/></svg>
                        </span>
                        <span>Quick<span class="accent">Man</span></span>
                    </div>
                    <p style="font-size:14px;color:#94A3B8;max-width:340px;">
                        Fresh neighborhood bakery, farm produce, barista coffee, chef meals, and daily essentials — dispatched from hyperlocal QuickHubs across Cairo, Giza, Alexandria, and Mansoura.
                    </p>
                </div>

                <div>
                    <h4>Explore</h4>
                    <a href="{{ route('shop.index') }}">All Products</a>
                    <a href="{{ route('deals.index') }}">QuickDrops Deals</a>
                    <a href="{{ route('bundles.index') }}">Chef Bundles</a>
                    <a href="{{ route('cart.index') }}">Your Basket</a>
                </div>

                <div>
                    <h4>Account</h4>
                    <a href="{{ route('account.index') }}">My QuickPass & Wallet</a>
                    <a href="{{ route('orders.index') }}">Order Tracking</a>
                    <a href="{{ route('login') }}">Sign In</a>
                    <a href="{{ route('register') }}">Create Account</a>
                </div>

                <div>
                    <h4>QuickDawn Morning Drops</h4>
                    <p style="font-size:13.5px;color:#94A3B8;margin:0 0 12px;">Get weekly flash drop codes and new QuickHub announcements.</p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" style="display:flex;gap:8px;">
                        @csrf
                        <input type="email" name="email" required placeholder="you@domain.com" class="form-control" style="background:#1E293B;border-color:#334155;color:#fff;">
                        <button type="submit" class="btn btn-primary btn-sm">Join</button>
                    </form>
                </div>
            </div>

            <div class="qm-footer-bottom">
                <span>© {{ date('Y') }} QuickMan Market. Crafted with Laravel 13 &amp; Blade.</span>
                <span>Support: {{ setting('support_phone', '+20 100 555 0199') }} · {{ setting('support_email', 'hello@quickman.eg') }}</span>
            </div>
        </div>
    </footer>

    <script src="{{ asset('assets/js/quickman.js') }}"></script>
</body>
</html>
