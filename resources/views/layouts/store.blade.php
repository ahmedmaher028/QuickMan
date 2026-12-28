<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'QuickMan — Fresh Groceries Delivered')</title>
    <meta name="description" content="@yield('meta_description', setting('store_tagline', 'Fresh groceries and everyday essentials from your neighborhood.'))">
    <meta name="theme-color" content="#1f6f50">
    <script>
        (function () {
            try {
                var theme = localStorage.getItem('quickman-theme');
                if (theme === 'dark' || (!theme && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            } catch (e) {}
        })();
    </script>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/quickman-mark.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/quickman.css') }}">
</head>
<body>
    @php
        $storeOptions = $availableStores ?? collect();
        $lockedStoreAdmin = auth()->check() && auth()->user()->isAdmin() && ! auth()->user()->isSuperAdmin();
    @endphp

    @if(setting('announcement_bar_enabled', true))
        <div class="announcement">
            {{ setting('announcement_bar_text', 'Free delivery on orders over EGP 450 · Use QUICK50 for EGP 50 off your first order') }}
        </div>
    @endif

    <header class="site-header">
        <div class="container">
            <div class="header-inner">
                <a href="{{ route('home') }}" class="brand" aria-label="QuickMan home">
                    <span class="brand-mark"><img src="{{ asset('assets/images/quickman-mark.svg') }}" alt=""></span>
                    <span>Quick<em>Man</em></span>
                </a>

                <form action="{{ route('shop.index') }}" method="GET" class="header-search" role="search">
                    <x-icon name="search" :size="18" />
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search groceries, coffee, bakery..." aria-label="Search products">
                </form>

                <div class="header-actions">
                    @if($storeOptions->count() > 1 && ! $lockedStoreAdmin)
                        <form action="{{ route('store.switch') }}" method="POST" class="store-switcher">
                            @csrf
                            <x-icon name="store" :size="16" />
                            <select name="store_id" onchange="this.form.submit()" aria-label="Choose store">
                                @foreach($storeOptions as $storeOption)
                                    <option value="{{ $storeOption->id }}" @selected(($currentStore ?? null)?->id === $storeOption->id)>
                                        {{ $storeOption->name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    @endif

                    @if(isset($activeZones) && $activeZones->isNotEmpty())
                        <form action="{{ route('cart.zone.set') }}" method="POST" class="zone-switcher">
                            @csrf
                            <x-icon name="map-pin" :size="16" />
                            <select name="delivery_zone_id" onchange="this.form.submit()" aria-label="Choose delivery area">
                                @foreach($activeZones as $zone)
                                    <option value="{{ $zone->id }}" @selected(($currentCart?->delivery_zone_id ?? session('quickman_delivery_zone_id')) === $zone->id)>
                                        {{ $zone->name }} · {{ $zone->eta_label }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    @endif

                    <button type="button" class="theme-toggle" data-theme-toggle aria-label="Toggle dark mode" title="Toggle dark mode">
                        <span class="theme-icon-light"><x-icon name="sun" :size="18" /></span>
                        <span class="theme-icon-dark"><x-icon name="moon" :size="18" /></span>
                    </button>

                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="header-link">
                                <x-icon name="grid" :size="18" />
                                <span>Admin</span>
                            </a>
                        @elseif(auth()->user()->isStoreOwner())
                            <a href="{{ route('partner.dashboard') }}" class="header-link">
                                <x-icon name="store" :size="18" />
                                <span>Partner</span>
                            </a>
                        @elseif(auth()->user()->isRider())
                            <a href="{{ route('rider.dashboard') }}" class="header-link">
                                <x-icon name="bike" :size="18" />
                                <span>Rider</span>
                            </a>
                        @endif
                        @if(! auth()->user()->isStoreOwner() && ! auth()->user()->isRider())
                            <a href="{{ route('account.index') }}" class="header-link">
                                <x-icon name="user" :size="18" />
                                <span>{{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</span>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="header-link">
                            <x-icon name="user" :size="18" />
                            <span>Sign in</span>
                        </a>
                    @endauth

                    <a href="{{ route('cart.index') }}" class="cart-button" aria-label="Open cart">
                        <x-icon name="bag" :size="18" />
                        <span class="cart-label">Cart</span>
                        <span class="cart-count">{{ $cartCount ?? 0 }}</span>
                    </a>

                    <button type="button" class="mobile-toggle" data-drawer-open aria-label="Open menu">
                        <x-icon name="menu" />
                    </button>
                </div>
            </div>

            <nav class="category-nav" aria-label="Shop navigation">
                <div class="category-nav-inner">
                    <a href="{{ route('home') }}" class="nav-link {{ active_route('home') }}">Home</a>
                    <a href="{{ route('shop.index') }}" class="nav-link {{ active_route('shop.index') }}">All groceries</a>
                    <a href="{{ route('deals.index') }}" class="nav-link is-deal {{ active_route('deals.index') }}">Weekly deals</a>
                    <a href="{{ route('offers.index') }}" class="nav-link {{ active_route(['offers.index', 'bundles.index']) }}">Offers</a>
                    <a href="{{ route('subscriptions.index') }}" class="nav-link {{ active_route('subscriptions.index') }}">Subscriptions</a>
                    <a href="{{ route('join.store') }}" class="nav-link {{ active_route('join.store') }}">Sell on QuickMan</a>
                    <a href="{{ route('join.rider') }}" class="nav-link {{ active_route('join.rider') }}">Ride with QuickMan</a>
                    @foreach($navCategories ?? [] as $navCat)
                        <a href="{{ route('categories.show', $navCat) }}" class="nav-link {{ request()->route('category')?->id === $navCat->id ? 'is-active' : '' }}">
                            {{ $navCat->name }}
                        </a>
                    @endforeach
                </div>
            </nav>
        </div>
    </header>

    <div class="mobile-drawer" data-drawer>
        <div class="drawer-panel">
            <div class="drawer-head">
                <span class="brand">
                    <span class="brand-mark"><img src="{{ asset('assets/images/quickman-mark.svg') }}" alt=""></span>
                    <span>Quick<em>Man</em></span>
                </span>
                <button type="button" class="btn btn-outline btn-icon" data-drawer-close aria-label="Close menu">
                    <x-icon name="close" :size="18" />
                </button>
            </div>
            <nav class="drawer-links" aria-label="Mobile navigation">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('shop.index') }}">All groceries</a>
                <a href="{{ route('deals.index') }}">Weekly deals</a>
                <a href="{{ route('offers.index') }}">Offers</a>
                <a href="{{ route('subscriptions.index') }}">Subscriptions</a>
                <a href="{{ route('join.store') }}">Sell on QuickMan</a>
                <a href="{{ route('join.rider') }}">Ride with QuickMan</a>
                @foreach($navCategories ?? [] as $navCat)
                    <a href="{{ route('categories.show', $navCat) }}">{{ $navCat->name }}</a>
                @endforeach
            </nav>
            @if($storeOptions->count() > 1 && ! $lockedStoreAdmin)
                <form action="{{ route('store.switch') }}" method="POST" class="drawer-store-switch">
                    @csrf
                    <label for="drawer-store-select">Shopping at</label>
                    <select id="drawer-store-select" name="store_id" class="form-control" onchange="this.form.submit()">
                        @foreach($storeOptions as $storeOption)
                            <option value="{{ $storeOption->id }}" @selected(($currentStore ?? null)?->id === $storeOption->id)>
                                {{ $storeOption->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            @endif
            <div class="drawer-actions">
                <button type="button" class="theme-toggle theme-toggle-block" data-theme-toggle aria-label="Toggle dark mode">
                    <span class="theme-icon-light"><x-icon name="sun" :size="18" /> Light mode</span>
                    <span class="theme-icon-dark"><x-icon name="moon" :size="18" /> Dark mode</span>
                </button>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline btn-block">Admin dashboard</a>
                    @elseif(auth()->user()->isStoreOwner())
                        <a href="{{ route('partner.dashboard') }}" class="btn btn-outline btn-block">Partner dashboard</a>
                    @elseif(auth()->user()->isRider())
                        <a href="{{ route('rider.dashboard') }}" class="btn btn-outline btn-block">Rider dashboard</a>
                    @else
                        <a href="{{ route('account.index') }}" class="btn btn-outline btn-block">My account</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-block">Sign in</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-block">Create account</a>
                @endauth
            </div>
        </div>
    </div>

    <main class="container page-wrap">
        @if(session('success') || session('error') || $errors->any())
            <div class="flash-stack">
                @if(session('success'))
                    <div class="alert alert-success" data-autodismiss role="status">
                        <span>{{ session('success') }}</span>
                        <button type="button" class="alert-close" data-dismiss aria-label="Dismiss message"><x-icon name="close" :size="16" /></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-error" data-autodismiss role="alert">
                        <span>{{ session('error') }}</span>
                        <button type="button" class="alert-close" data-dismiss aria-label="Dismiss message"><x-icon name="close" :size="16" /></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-error" role="alert">
                        <span>Please check the highlighted fields and try again.</span>
                        <button type="button" class="alert-close" data-dismiss aria-label="Dismiss message"><x-icon name="close" :size="16" /></button>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="{{ route('home') }}" class="brand">
                        <span class="brand-mark"><img src="{{ asset('assets/images/quickman-mark.svg') }}" alt=""></span>
                        <span style="color:#fff">Quick<em style="color:#f5c577">Man</em></span>
                    </a>
                    <p>Your neighborhood grocery store, with fresh bakery, produce, coffee and everyday essentials delivered from local hubs.</p>
                </div>

                <div class="footer-col">
                    <h4>Shop</h4>
                    <a href="{{ route('shop.index') }}">All groceries</a>
                    <a href="{{ route('deals.index') }}">Weekly deals</a>
                    <a href="{{ route('offers.index') }}">Offers</a>
                    <a href="{{ route('subscriptions.index') }}">Subscriptions</a>
                    <a href="{{ route('join.store') }}">Sell on QuickMan</a>
                    <a href="{{ route('join.rider') }}">Ride with QuickMan</a>
                </div>

                <div class="footer-col">
                    <h4>Account</h4>
                    @auth
                        <a href="{{ route('account.index') }}">Account overview</a>
                        <a href="{{ route('orders.index') }}">Your orders</a>
                    @else
                        <a href="{{ route('login') }}">Sign in</a>
                        <a href="{{ route('register') }}">Create account</a>
                    @endauth
                    <a href="{{ route('account.index') }}#support">Customer support</a>
                </div>

                <div class="footer-col footer-newsletter">
                    <h4>Weekly offers</h4>
                    <p>New deals and seasonal picks, sent once a week.</p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-form">
                        @csrf
                        <input type="email" name="email" required placeholder="you@example.com" aria-label="Email address">
                        <button type="submit">Join</button>
                    </form>
                </div>
            </div>

            <div class="footer-bottom">
                <span>© {{ date('Y') }} QuickMan. All rights reserved.</span>
                <span>{{ setting('support_phone', '+20 100 555 0199') }} · {{ setting('support_email', 'hello@quickman.eg') }}</span>
            </div>
        </div>
    </footer>

    <script src="{{ asset('assets/js/quickman.js') }}"></script>
</body>
</html>
