<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-deal-ended="{{ __('common.deal_ended') }}" data-unit-hours="{{ __('common.hours_short') }}" data-unit-minutes="{{ __('common.minutes_short') }}" data-unit-seconds="{{ __('common.seconds_short') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $defaultTagline = __('layouts/store.meta_description');
        $storedTagline = setting('store_tagline', $defaultTagline);
        $seededTaglines = [
            'Fresh groceries and everyday essentials from your neighborhood.',
            'Your neighborhood, delivered at lightning speed.',
        ];
        $tagline = app()->getLocale() !== 'en' && in_array($storedTagline, $seededTaglines, true)
            ? $defaultTagline
            : $storedTagline;
    @endphp
    <title>@yield('title', __('layouts/store.default_title'))</title>
    <meta name="description" content="@yield('meta_description', $tagline)">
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
        @php
            $defaultAnnouncement = __('layouts/store.default_announcement');
            $storedAnnouncement = setting('announcement_bar_text', $defaultAnnouncement);
            $seededAnnouncements = [
                'Free delivery on orders over EGP 450 · Use QUICK50 for EGP 50 off your first order',
                'Use code QUICK50 for EGP 50 off your first basket · Free delivery over EGP 450!',
            ];
            $announcement = app()->getLocale() !== 'en' && in_array($storedAnnouncement, $seededAnnouncements, true)
                ? $defaultAnnouncement
                : $storedAnnouncement;
        @endphp
        <div class="announcement">
            {{ $announcement }}
        </div>
    @endif

    <header class="site-header">
        <div class="container">
            <div class="header-inner">
                <a href="{{ route('home') }}" class="brand" aria-label="{{ __('layouts/store.brand_home_aria') }}">
                    <span class="brand-mark"><img src="{{ asset('assets/images/quickman-mark.svg') }}" alt=""></span>
                    <span>Quick<em>Man</em></span>
                </a>

                <form action="{{ route('shop.index') }}" method="GET" class="header-search" role="search">
                    <x-icon name="search" :size="18" />
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('layouts/store.search_placeholder') }}" aria-label="{{ __('layouts/store.search_aria') }}">
                </form>

                <div class="header-actions">
                    @if($storeOptions->count() > 1 && ! $lockedStoreAdmin)
                        <form action="{{ route('store.switch') }}" method="POST" class="store-switcher">
                            @csrf
                            <x-icon name="store" :size="16" />
                            <select name="store_id" onchange="this.form.submit()" aria-label="{{ __('layouts/store.choose_store') }}">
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
                            <select name="delivery_zone_id" onchange="this.form.submit()" aria-label="{{ __('layouts/store.choose_delivery_area') }}">
                                @foreach($activeZones as $zone)
                                    <option value="{{ $zone->id }}" @selected(($currentCart?->delivery_zone_id ?? session('quickman_delivery_zone_id')) === $zone->id)>
                                        {{ $zone->displayName() }} · {{ $zone->eta_label }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    @endif

                    <x-language-switcher />

                    <button type="button" class="theme-toggle" data-theme-toggle aria-label="{{ __('layouts/store.toggle_dark_mode') }}" title="{{ __('layouts/store.toggle_dark_mode') }}">
                        <span class="theme-icon-light"><x-icon name="sun" :size="18" /></span>
                        <span class="theme-icon-dark"><x-icon name="moon" :size="18" /></span>
                    </button>

                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="header-link">
                                <x-icon name="grid" :size="18" />
                                <span>{{ __('layouts/store.admin') }}</span>
                            </a>
                        @elseif(auth()->user()->isStoreOwner())
                            <a href="{{ route('partner.dashboard') }}" class="header-link">
                                <x-icon name="store" :size="18" />
                                <span>{{ __('layouts/store.partner') }}</span>
                            </a>
                        @elseif(auth()->user()->isRider())
                            <a href="{{ route('rider.dashboard') }}" class="header-link">
                                <x-icon name="bike" :size="18" />
                                <span>{{ __('layouts/store.rider') }}</span>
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
                            <span>{{ __('layouts/store.sign_in') }}</span>
                        </a>
                    @endauth

                    <a href="{{ route('cart.index') }}" class="cart-button" aria-label="{{ __('layouts/store.open_cart') }}">
                        <x-icon name="bag" :size="18" />
                        <span class="cart-label">{{ __('layouts/store.cart') }}</span>
                        <span class="cart-count">{{ $cartCount ?? 0 }}</span>
                    </a>

                    <button type="button" class="mobile-toggle" data-drawer-open aria-label="{{ __('layouts/store.open_menu') }}">
                        <x-icon name="menu" />
                    </button>
                </div>
            </div>

            <nav class="category-nav" aria-label="{{ __('layouts/store.shop_navigation') }}">
                <div class="category-nav-inner">
                    <a href="{{ route('home') }}" class="nav-link {{ active_route('home') }}">{{ __('layouts/store.home') }}</a>
                    <a href="{{ route('shop.index') }}" class="nav-link {{ active_route('shop.index') }}">{{ __('layouts/store.all_groceries') }}</a>
                    <a href="{{ route('deals.index') }}" class="nav-link is-deal {{ active_route('deals.index') }}">{{ __('layouts/store.weekly_deals') }}</a>
                    <a href="{{ route('offers.index') }}" class="nav-link {{ active_route(['offers.index', 'bundles.index']) }}">{{ __('layouts/store.offers') }}</a>
                    <a href="{{ route('subscriptions.index') }}" class="nav-link {{ active_route('subscriptions.index') }}">{{ __('layouts/store.subscriptions') }}</a>
                    <a href="{{ route('join.store') }}" class="nav-link {{ active_route('join.store') }}">{{ __('layouts/store.sell_on_quickman') }}</a>
                    <a href="{{ route('join.rider') }}" class="nav-link {{ active_route('join.rider') }}">{{ __('layouts/store.ride_with_quickman') }}</a>
                    @foreach($navCategories ?? [] as $navCat)
                        <a href="{{ route('categories.show', $navCat) }}" class="nav-link {{ request()->route('category')?->id === $navCat->id ? 'is-active' : '' }}">
                            {{ $navCat->displayName() }}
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
                <button type="button" class="btn btn-outline btn-icon" data-drawer-close aria-label="{{ __('layouts/store.close_menu') }}">
                    <x-icon name="close" :size="18" />
                </button>
            </div>
            <nav class="drawer-links" aria-label="{{ __('layouts/store.mobile_navigation') }}">
                <a href="{{ route('home') }}">{{ __('layouts/store.home') }}</a>
                <a href="{{ route('shop.index') }}">{{ __('layouts/store.all_groceries') }}</a>
                <a href="{{ route('deals.index') }}">{{ __('layouts/store.weekly_deals') }}</a>
                <a href="{{ route('offers.index') }}">{{ __('layouts/store.offers') }}</a>
                <a href="{{ route('subscriptions.index') }}">{{ __('layouts/store.subscriptions') }}</a>
                <a href="{{ route('join.store') }}">{{ __('layouts/store.sell_on_quickman') }}</a>
                <a href="{{ route('join.rider') }}">{{ __('layouts/store.ride_with_quickman') }}</a>
                @foreach($navCategories ?? [] as $navCat)
                    <a href="{{ route('categories.show', $navCat) }}">{{ $navCat->displayName() }}</a>
                @endforeach
            </nav>
            @if($storeOptions->count() > 1 && ! $lockedStoreAdmin)
                <form action="{{ route('store.switch') }}" method="POST" class="drawer-store-switch">
                    @csrf
                    <label for="drawer-store-select">{{ __('layouts/store.shopping_at') }}</label>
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
                <x-language-switcher />
                <button type="button" class="theme-toggle theme-toggle-block" data-theme-toggle aria-label="{{ __('layouts/store.toggle_dark_mode') }}">
                    <span class="theme-icon-light"><x-icon name="sun" :size="18" /> {{ __('layouts/store.light_mode') }}</span>
                    <span class="theme-icon-dark"><x-icon name="moon" :size="18" /> {{ __('layouts/store.dark_mode') }}</span>
                </button>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline btn-block">{{ __('layouts/store.admin_dashboard') }}</a>
                    @elseif(auth()->user()->isStoreOwner())
                        <a href="{{ route('partner.dashboard') }}" class="btn btn-outline btn-block">{{ __('layouts/store.partner_dashboard') }}</a>
                    @elseif(auth()->user()->isRider())
                        <a href="{{ route('rider.dashboard') }}" class="btn btn-outline btn-block">{{ __('layouts/store.rider_dashboard') }}</a>
                    @else
                        <a href="{{ route('account.index') }}" class="btn btn-outline btn-block">{{ __('layouts/store.my_account') }}</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-block">{{ __('layouts/store.sign_in') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-block">{{ __('layouts/store.create_account') }}</a>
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
                        <button type="button" class="alert-close" data-dismiss aria-label="{{ __('layouts/store.dismiss_message') }}"><x-icon name="close" :size="16" /></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-error" data-autodismiss role="alert">
                        <span>{{ session('error') }}</span>
                        <button type="button" class="alert-close" data-dismiss aria-label="{{ __('layouts/store.dismiss_message') }}"><x-icon name="close" :size="16" /></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-error" role="alert">
                        <span>{{ __('layouts/store.check_fields') }}</span>
                        <button type="button" class="alert-close" data-dismiss aria-label="{{ __('layouts/store.dismiss_message') }}"><x-icon name="close" :size="16" /></button>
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
                    <p>{{ __('layouts/store.footer_tagline') }}</p>
                </div>

                <div class="footer-col">
                    <h4>{{ __('layouts/store.footer_shop') }}</h4>
                    <a href="{{ route('shop.index') }}">{{ __('layouts/store.all_groceries') }}</a>
                    <a href="{{ route('deals.index') }}">{{ __('layouts/store.weekly_deals') }}</a>
                    <a href="{{ route('offers.index') }}">{{ __('layouts/store.offers') }}</a>
                    <a href="{{ route('subscriptions.index') }}">{{ __('layouts/store.subscriptions') }}</a>
                    <a href="{{ route('join.store') }}">{{ __('layouts/store.sell_on_quickman') }}</a>
                    <a href="{{ route('join.rider') }}">{{ __('layouts/store.ride_with_quickman') }}</a>
                </div>

                <div class="footer-col">
                    <h4>{{ __('layouts/store.footer_account') }}</h4>
                    @auth
                        <a href="{{ route('account.index') }}">{{ __('layouts/store.account_overview') }}</a>
                        <a href="{{ route('orders.index') }}">{{ __('layouts/store.your_orders') }}</a>
                    @else
                        <a href="{{ route('login') }}">{{ __('layouts/store.sign_in') }}</a>
                        <a href="{{ route('register') }}">{{ __('layouts/store.create_account') }}</a>
                    @endauth
                    <a href="{{ route('account.index') }}#support">{{ __('layouts/store.customer_support') }}</a>
                </div>

                <div class="footer-col footer-newsletter">
                    <h4>{{ __('layouts/store.weekly_offers') }}</h4>
                    <p>{{ __('layouts/store.newsletter_text') }}</p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-form">
                        @csrf
                        <input type="email" name="email" required placeholder="{{ __('layouts/store.email_placeholder') }}" aria-label="{{ __('layouts/store.email_label') }}">
                        <button type="submit">{{ __('layouts/store.join') }}</button>
                    </form>
                </div>
            </div>

            <div class="footer-bottom">
                <span>{{ __('layouts/store.rights', ['year' => date('Y')]) }}</span>
                <span>{{ setting('support_phone', '+20 100 555 0199') }} · {{ setting('support_email', 'hello@quickman.eg') }}</span>
            </div>
        </div>
    </footer>

    <script src="{{ asset('assets/js/quickman.js') }}"></script>
</body>
</html>
