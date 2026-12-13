<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Command Center') — QuickMan</title>
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body>
    <div class="adm-shell">
        <aside class="adm-sidebar">
            <a href="{{ route('admin.dashboard') }}" class="adm-brand">
                <span class="adm-brand-mark">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/></svg>
                </span>
                <span>Quick<span style="color:#FF6B2B;">Man</span> <small style="font-weight:500;font-size:11px;color:#94A3B8;">Admin</small></span>
            </a>

            <div class="adm-nav-group">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="adm-link {{ active_route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.orders.index') }}" class="adm-link {{ active_route('admin.orders.*') }}">Orders &amp; Dispatch</a>

            <div class="adm-nav-group">Catalog &amp; Inventory</div>
            <a href="{{ route('admin.products.index') }}" class="adm-link {{ active_route('admin.products.*') }}">Products &amp; Stock</a>
            <a href="{{ route('admin.categories.index') }}" class="adm-link {{ active_route('admin.categories.*') }}">Categories</a>
            <a href="{{ route('admin.brands.index') }}" class="adm-link {{ active_route('admin.brands.*') }}">Brands &amp; Artisans</a>
            <a href="{{ route('admin.bundles.index') }}" class="adm-link {{ active_route('admin.bundles.*') }}">Chef Bundles</a>

            <div class="adm-nav-group">Growth &amp; Care</div>
            <a href="{{ route('admin.customers.index') }}" class="adm-link {{ active_route('admin.customers.*') }}">Customers &amp; Wallets</a>
            <a href="{{ route('admin.coupons.index') }}" class="adm-link {{ active_route('admin.coupons.*') }}">Coupons</a>
            <a href="{{ route('admin.banners.index') }}" class="adm-link {{ active_route('admin.banners.*') }}">Banners &amp; Campaigns</a>
            <a href="{{ route('admin.reviews.index') }}" class="adm-link {{ active_route('admin.reviews.*') }}">Reviews Moderation</a>
            <a href="{{ route('admin.tickets.index') }}" class="adm-link {{ active_route('admin.tickets.*') }}">Support Tickets</a>

            <div class="adm-nav-group">Logistics &amp; System</div>
            <a href="{{ route('admin.zones.index') }}" class="adm-link {{ active_route('admin.zones.*') }}">QuickHub Zones &amp; Slots</a>
            <a href="{{ route('admin.staff.index') }}" class="adm-link {{ active_route('admin.staff.*') }}">Staff, Riders &amp; RBAC</a>
            <a href="{{ route('admin.audit-logs.index') }}" class="adm-link {{ active_route('admin.audit-logs.*') }}">Audit Logs</a>
            <a href="{{ route('admin.settings.index') }}" class="adm-link {{ active_route('admin.settings.*') }}">Store Settings</a>

            <div style="margin-top:auto;padding:16px;">
                <a href="{{ route('home') }}" class="adm-btn adm-btn-light" style="width:100%;justify-content:center;">↗ View Storefront</a>
            </div>
        </aside>

        <div class="adm-main">
            <header class="adm-topbar">
                <div>
                    <h1 style="font-size:19px;">@yield('heading', 'Command Center')</h1>
                </div>
                <div style="display:flex;align-items:center;gap:12px;">
                    <span class="badge badge-indigo">{{ auth()->user()?->role?->label() }}</span>
                    <span style="font-weight:600;">{{ auth()->user()?->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">Sign Out</button>
                    </form>
                </div>
            </header>

            <main class="adm-content">
                @if(session('success'))
                    <div class="adm-alert adm-alert-success">✓ {{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="adm-alert adm-alert-error">! {{ session('error') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
