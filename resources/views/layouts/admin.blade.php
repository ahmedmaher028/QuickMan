<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('layouts/admin.default_title')) — {{ __('layouts/admin.title_suffix') }}</title>
    <meta name="theme-color" content="#17231c">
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
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body>
    <div class="adm-shell">
        <aside class="adm-sidebar" data-admin-sidebar>
            <a href="{{ route('admin.dashboard') }}" class="adm-brand">
                <span class="adm-brand-mark"><img src="{{ asset('assets/images/quickman-mark.svg') }}" alt=""></span>
                <span>Quick<em>Man</em></span>
                <span class="adm-brand-tag">{{ __('layouts/admin.brand_tag') }}</span>
            </a>

            <div class="adm-nav-group">{{ __('layouts/admin.overview') }}</div>
            <a href="{{ route('admin.dashboard') }}" class="adm-link {{ active_route('admin.dashboard') }}">
                <x-icon name="grid" :size="17" /> {{ __('layouts/admin.dashboard') }}
            </a>
            <a href="{{ route('admin.orders.index') }}" class="adm-link {{ active_route('admin.orders.*') }}">
                <x-icon name="clipboard" :size="17" /> {{ __('layouts/admin.orders_dispatch') }}
            </a>

            <div class="adm-nav-group">{{ __('layouts/admin.catalog') }}</div>
            <a href="{{ route('admin.products.index') }}" class="adm-link {{ active_route('admin.products.*') }}">
                <x-icon name="bag" :size="17" /> {{ __('layouts/admin.products_stock') }}
            </a>
            <a href="{{ route('admin.categories.index') }}" class="adm-link {{ active_route('admin.categories.*') }}">
                <x-icon name="layers" :size="17" /> {{ __('layouts/admin.categories') }}
            </a>
            <a href="{{ route('admin.brands.index') }}" class="adm-link {{ active_route('admin.brands.*') }}">
                <x-icon name="store" :size="17" /> {{ __('layouts/admin.brands') }}
            </a>
            <a href="{{ route('admin.bundles.index') }}" class="adm-link {{ active_route('admin.bundles.*') }}">
                <x-icon name="package" :size="17" /> {{ __('layouts/admin.grouped_offers') }}
            </a>

            <div class="adm-nav-group">{{ __('layouts/admin.customers_marketing') }}</div>
            <a href="{{ route('admin.customers.index') }}" class="adm-link {{ active_route('admin.customers.*') }}">
                <x-icon name="users" :size="17" /> {{ __('layouts/admin.customers') }}
            </a>
            <a href="{{ route('admin.coupons.index') }}" class="adm-link {{ active_route('admin.coupons.*') }}">
                <x-icon name="tag" :size="17" /> {{ __('layouts/admin.coupons') }}
            </a>
            <a href="{{ route('admin.banners.index') }}" class="adm-link {{ active_route('admin.banners.*') }}">
                <x-icon name="sparkles" :size="17" /> {{ __('layouts/admin.banners') }}
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="adm-link {{ active_route('admin.reviews.*') }}">
                <x-icon name="star" :size="17" /> {{ __('layouts/admin.reviews') }}
            </a>
            <a href="{{ route('admin.tickets.index') }}" class="adm-link {{ active_route('admin.tickets.*') }}">
                <x-icon name="chat" :size="17" /> {{ __('layouts/admin.support_tickets') }}
            </a>

            <div class="adm-nav-group">{{ __('layouts/admin.operations') }}</div>
            <a href="{{ route('admin.zones.index') }}" class="adm-link {{ active_route('admin.zones.*') }}">
                <x-icon name="map-pin" :size="17" /> {{ __('layouts/admin.zones_slots') }}
            </a>
            <a href="{{ route('admin.staff.index') }}" class="adm-link {{ active_route('admin.staff.*') }}">
                <x-icon name="user" :size="17" /> {{ __('layouts/admin.staff') }}
            </a>
            <a href="{{ route('admin.riders.index') }}" class="adm-link {{ active_route('admin.riders.*') }}">
                <x-icon name="bike" :size="17" /> {{ __('layouts/admin.riders_zones') }}
            </a>
            <a href="{{ route('admin.subscriptions.index') }}" class="adm-link {{ active_route('admin.subscriptions.*') }}">
                <x-icon name="crown" :size="17" /> {{ __('layouts/admin.subscriptions') }}
            </a>
            <a href="{{ route('admin.audit-logs.index') }}" class="adm-link {{ active_route('admin.audit-logs.*') }}">
                <x-icon name="clipboard" :size="17" /> {{ __('layouts/admin.audit_logs') }}
            </a>
            <a href="{{ route('admin.settings.index') }}" class="adm-link {{ active_route('admin.settings.*') }}">
                <x-icon name="settings" :size="17" /> {{ __('layouts/admin.store_settings') }}
            </a>

            @if(auth()->user()?->isSuperAdmin())
                <div class="adm-nav-group">{{ __('layouts/admin.platform') }}</div>
                <a href="{{ route('admin.stores.index') }}" class="adm-link {{ active_route('admin.stores.*') }}">
                    <x-icon name="store" :size="17" /> {{ __('layouts/admin.stores') }}
                </a>
            @endif

            <div class="adm-sidebar-footer">
                <a href="{{ route('home') }}" class="adm-link" style="margin: 0;">
                    <x-icon name="arrow-right" :size="16" /> {{ __('layouts/admin.view_storefront') }}
                </a>
            </div>
        </aside>

        <div class="adm-backdrop" data-admin-backdrop></div>

        <div class="adm-main">
            <header class="adm-topbar">
                <div class="adm-topbar-left">
                    <button type="button" class="adm-menu-btn" data-admin-toggle aria-label="{{ __('layouts/admin.toggle_navigation') }}">
                        <x-icon name="menu" :size="19" />
                    </button>
                    <div style="min-width: 0;">
                        <div class="adm-topbar-crumb">{{ __('layouts/admin.crumb', ['store' => ($currentStore ?? null)?->name ?? 'QuickMan']) }} / @yield('section', __('layouts/admin.overview'))</div>
                        <div class="adm-topbar-title">@yield('heading', __('layouts/admin.default_heading'))</div>
                    </div>
                </div>

                <div class="adm-topbar-right">
                    @php
                        $adminStore = $currentStore ?? null;
                        $storeOptions = $availableStores ?? collect();
                        if ($storeOptions->isEmpty() && $adminStore) {
                            $storeOptions = collect([$adminStore]);
                        }
                    @endphp

                    @if(auth()->user()?->isSuperAdmin())
                        <form method="POST" action="{{ route('admin.stores.switch') }}" class="adm-store-switch">
                            @csrf
                            <x-icon name="store" :size="15" />
                            <select name="store_id" onchange="this.form.submit()" aria-label="{{ __('layouts/admin.switch_active_store') }}">
                                @foreach($storeOptions as $storeOption)
                                    <option value="{{ $storeOption->id }}" @selected(($adminStore?->id) === $storeOption->id)>{{ $storeOption->name }}</option>
                                @endforeach
                            </select>
                        </form>
                    @elseif($adminStore)
                        <span class="adm-store-chip">
                            <x-icon name="store" :size="15" /> {{ $adminStore->name }}
                        </span>
                    @endif

                    <x-language-switcher />

                    <button type="button" class="adm-theme-toggle" data-theme-toggle aria-label="{{ __('layouts/admin.toggle_dark_mode') }}" title="{{ __('layouts/admin.toggle_dark_mode') }}">
                        <span class="theme-icon-light"><x-icon name="sun" :size="17" /></span>
                        <span class="theme-icon-dark"><x-icon name="moon" :size="17" /></span>
                    </button>

                    <div class="adm-user-chip">
                        <span class="adm-avatar">{{ auth()->user()?->initials }}</span>
                        <span class="adm-user-meta">
                            <strong>{{ auth()->user()?->name }}</strong>
                            <span>{{ auth()->user()?->role?->label() }}</span>
                        </span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">{{ __('layouts/admin.sign_out') }}</button>
                    </form>
                </div>
            </header>

            <main class="adm-content">
                @if(session('success'))
                    <div class="adm-alert adm-alert-success" role="status">
                        <span>{{ session('success') }}</span>
                        <button type="button" class="adm-alert-close" data-dismiss aria-label="{{ __('layouts/admin.dismiss') }}"><x-icon name="close" :size="15" /></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="adm-alert adm-alert-error" role="alert">
                        <span>{{ session('error') }}</span>
                        <button type="button" class="adm-alert-close" data-dismiss aria-label="{{ __('layouts/admin.dismiss') }}"><x-icon name="close" :size="15" /></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="adm-alert adm-alert-error" role="alert">
                        <span>{{ __('layouts/admin.check_fields') }}</span>
                        <button type="button" class="adm-alert-close" data-dismiss aria-label="{{ __('layouts/admin.dismiss') }}"><x-icon name="close" :size="15" /></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('assets/js/admin.js') }}"></script>
</body>
</html>
