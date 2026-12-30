<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('layouts/admin-guest.default_title')) — {{ __('layouts/admin-guest.title_suffix') }}</title>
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
                <span class="adm-auth-eyebrow">{{ __('layouts/admin-guest.eyebrow') }}</span>
                <h1>{{ __('layouts/admin-guest.headline') }}</h1>
                <p>{{ __('layouts/admin-guest.description') }}</p>
            </div>

            <ul class="adm-auth-points">
                <li><x-icon name="clipboard" :size="16" /> {{ __('layouts/admin-guest.point_orders') }}</li>
                <li><x-icon name="bag" :size="16" /> {{ __('layouts/admin-guest.point_catalog') }}</li>
                <li><x-icon name="store" :size="16" /> {{ __('layouts/admin-guest.point_multistore') }}</li>
            </ul>

            <div class="adm-auth-side-foot">
                <span>{{ __('layouts/admin-guest.brand') }}</span>
                <a href="{{ route('home') }}">{{ __('layouts/admin-guest.back_to_storefront') }} <x-icon name="arrow-right" :size="14" /></a>
            </div>
        </aside>

        <section class="adm-auth-card-wrap">
            <div class="adm-auth-card">
                <div class="adm-auth-theme">
                    <x-language-switcher />
                    <button type="button" class="adm-theme-toggle" data-theme-toggle aria-label="{{ __('layouts/admin-guest.toggle_dark_mode') }}" title="{{ __('layouts/admin-guest.toggle_dark_mode') }}">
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
