<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — QuickMan Admin</title>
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
                <span class="adm-brand-tag">Admin</span>
            </a>

            <div class="adm-nav-group">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="adm-link {{ active_route('admin.dashboard') }}">
                <x-icon name="grid" :size="17" /> Dashboard
            </a>
            <a href="{{ route('admin.orders.index') }}" class="adm-link {{ active_route('admin.orders.*') }}">
                <x-icon name="clipboard" :size="17" /> Orders &amp; dispatch
            </a>

            <div class="adm-nav-group">Catalog</div>
            <a href="{{ route('admin.products.index') }}" class="adm-link {{ active_route('admin.products.*') }}">
                <x-icon name="bag" :size="17" /> Products &amp; stock
            </a>
            <a href="{{ route('admin.categories.index') }}" class="adm-link {{ active_route('admin.categories.*') }}">
                <x-icon name="layers" :size="17" /> Categories
            </a>
            <a href="{{ route('admin.brands.index') }}" class="adm-link {{ active_route('admin.brands.*') }}">
                <x-icon name="store" :size="17" /> Brands
            </a>
            <a href="{{ route('admin.bundles.index') }}" class="adm-link {{ active_route('admin.bundles.*') }}">
                <x-icon name="package" :size="17" /> Grouped offers
            </a>

            <div class="adm-nav-group">Customers &amp; marketing</div>
            <a href="{{ route('admin.customers.index') }}" class="adm-link {{ active_route('admin.customers.*') }}">
                <x-icon name="users" :size="17" /> Customers
            </a>
            <a href="{{ route('admin.coupons.index') }}" class="adm-link {{ active_route('admin.coupons.*') }}">
                <x-icon name="tag" :size="17" /> Coupons
            </a>
            <a href="{{ route('admin.banners.index') }}" class="adm-link {{ active_route('admin.banners.*') }}">
                <x-icon name="sparkles" :size="17" /> Banners
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="adm-link {{ active_route('admin.reviews.*') }}">
                <x-icon name="star" :size="17" /> Reviews
            </a>
            <a href="{{ route('admin.tickets.index') }}" class="adm-link {{ active_route('admin.tickets.*') }}">
                <x-icon name="chat" :size="17" /> Support tickets
            </a>

            <div class="adm-nav-group">Operations</div>
            <a href="{{ route('admin.zones.index') }}" class="adm-link {{ active_route('admin.zones.*') }}">
                <x-icon name="map-pin" :size="17" /> Zones &amp; slots
            </a>
            <a href="{{ route('admin.staff.index') }}" class="adm-link {{ active_route('admin.staff.*') }}">
                <x-icon name="user" :size="17" /> Staff
            </a>
            <a href="{{ route('admin.riders.index') }}" class="adm-link {{ active_route('admin.riders.*') }}">
                <x-icon name="bike" :size="17" /> Riders &amp; zones
            </a>
            <a href="{{ route('admin.subscriptions.index') }}" class="adm-link {{ active_route('admin.subscriptions.*') }}">
                <x-icon name="crown" :size="17" /> Subscriptions
            </a>
            <a href="{{ route('admin.audit-logs.index') }}" class="adm-link {{ active_route('admin.audit-logs.*') }}">
                <x-icon name="clipboard" :size="17" /> Audit logs
            </a>
            <a href="{{ route('admin.settings.index') }}" class="adm-link {{ active_route('admin.settings.*') }}">
                <x-icon name="settings" :size="17" /> Store settings
            </a>

            @if(auth()->user()?->isSuperAdmin())
                <div class="adm-nav-group">Platform</div>
                <a href="{{ route('admin.stores.index') }}" class="adm-link {{ active_route('admin.stores.*') }}">
                    <x-icon name="store" :size="17" /> Stores
                </a>
            @endif

            <div class="adm-sidebar-footer">
                <a href="{{ route('home') }}" class="adm-link" style="margin: 0;">
                    <x-icon name="arrow-right" :size="16" /> View storefront
                </a>
            </div>
        </aside>

        <div class="adm-backdrop" data-admin-backdrop></div>

        <div class="adm-main">
            <header class="adm-topbar">
                <div class="adm-topbar-left">
                    <button type="button" class="adm-menu-btn" data-admin-toggle aria-label="Toggle navigation">
                        <x-icon name="menu" :size="19" />
                    </button>
                    <div style="min-width: 0;">
                        <div class="adm-topbar-crumb">{{ ($currentStore ?? null)?->name ?? 'QuickMan' }} Admin / @yield('section', 'Overview')</div>
                        <div class="adm-topbar-title">@yield('heading', 'Dashboard')</div>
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
                            <select name="store_id" onchange="this.form.submit()" aria-label="Switch active store">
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

                    <button type="button" class="adm-theme-toggle" data-theme-toggle aria-label="Toggle dark mode" title="Toggle dark mode">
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
                        <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">Sign out</button>
                    </form>
                </div>
            </header>

            <main class="adm-content">
                @if(session('success'))
                    <div class="adm-alert adm-alert-success" role="status">
                        <span>{{ session('success') }}</span>
                        <button type="button" class="adm-alert-close" data-dismiss aria-label="Dismiss"><x-icon name="close" :size="15" /></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="adm-alert adm-alert-error" role="alert">
                        <span>{{ session('error') }}</span>
                        <button type="button" class="adm-alert-close" data-dismiss aria-label="Dismiss"><x-icon name="close" :size="15" /></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="adm-alert adm-alert-error" role="alert">
                        <span>Please fix the highlighted fields and submit again.</span>
                        <button type="button" class="adm-alert-close" data-dismiss aria-label="Dismiss"><x-icon name="close" :size="15" /></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('assets/js/admin.js') }}"></script>
</body>
</html>
