<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Rider') — QuickMan Rider</title>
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
            <a href="{{ route('rider.dashboard') }}" class="adm-brand">
                <span class="adm-brand-mark"><img src="{{ asset('assets/images/quickman-mark.svg') }}" alt=""></span>
                <span>Quick<em>Man</em></span>
                <span class="adm-brand-tag">Rider</span>
            </a>

            <div class="adm-nav-group">Deliveries</div>
            <a href="{{ route('rider.dashboard') }}" class="adm-link {{ active_route('rider.dashboard') }}">
                <x-icon name="grid" :size="17" /> Dashboard
            </a>
            <a href="{{ route('rider.deliveries.index') }}" class="adm-link {{ active_route('rider.deliveries.*') }}">
                <x-icon name="truck" :size="17" /> My deliveries
            </a>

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
                        <div class="adm-topbar-crumb">QuickMan Rider / @yield('section', 'Overview')</div>
                        <div class="adm-topbar-title">@yield('heading', 'Dashboard')</div>
                    </div>
                </div>

                <div class="adm-topbar-right">
                    <button type="button" class="adm-theme-toggle" data-theme-toggle aria-label="Toggle dark mode" title="Toggle dark mode">
                        <span class="theme-icon-light"><x-icon name="sun" :size="17" /></span>
                        <span class="theme-icon-dark"><x-icon name="moon" :size="17" /></span>
                    </button>

                    <div class="adm-user-chip">
                        <span class="adm-avatar">{{ auth()->user()?->initials }}</span>
                        <span class="adm-user-meta">
                            <strong>{{ auth()->user()?->name }}</strong>
                            <span>QuickMan Rider</span>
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
