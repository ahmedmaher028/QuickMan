<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Staff sign in') — QuickMan Admin</title>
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
<body class="adm-auth-body">
    <main class="adm-auth-shell">
        <aside class="adm-auth-side">
            <div>
                <a href="{{ route('home') }}" class="adm-auth-logo">
                    <img src="{{ asset('assets/images/quickman-logo-light.svg') }}" alt="QuickMan">
                </a>
                <span class="adm-auth-eyebrow">Operations console</span>
                <h1>Run every storefront from one clear command center.</h1>
                <p>Track orders, manage catalog and stock, coordinate riders and tune storefront campaigns for each store independently.</p>
            </div>

            <ul class="adm-auth-points">
                <li><x-icon name="clipboard" :size="16" /> Orders &amp; dispatch in one queue</li>
                <li><x-icon name="bag" :size="16" /> Store-scoped catalog and pricing</li>
                <li><x-icon name="store" :size="16" /> Multi-store tenancy built in</li>
            </ul>

            <div class="adm-auth-side-foot">
                <span>QuickMan Admin</span>
                <a href="{{ route('home') }}">Back to storefront <x-icon name="arrow-right" :size="14" /></a>
            </div>
        </aside>

        <section class="adm-auth-card-wrap">
            <div class="adm-auth-card">
                <div class="adm-auth-theme">
                    <button type="button" class="adm-theme-toggle" data-theme-toggle aria-label="Toggle dark mode" title="Toggle dark mode">
                        <span class="theme-icon-light"><x-icon name="sun" :size="17" /></span>
                        <span class="theme-icon-dark"><x-icon name="moon" :size="17" /></span>
                    </button>
                </div>
                @yield('content')
            </div>
        </section>
    </main>
    <script src="{{ asset('assets/js/admin.js') }}"></script>
</body>
</html>
