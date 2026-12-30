<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('layouts/partner.default_title')) — {{ __('layouts/partner.title_suffix') }}</title>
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
    @php $partnerStore = $store ?? ($currentStore ?? null); @endphp
    <div class="adm-shell">
        <aside class="adm-sidebar" data-admin-sidebar>
            <a href="{{ route('partner.dashboard') }}" class="adm-brand">
                <span class="adm-brand-mark"><img src="{{ asset('assets/images/quickman-mark.svg') }}" alt=""></span>
                <span>Quick<em>Man</em></span>
                <span class="adm-brand-tag">{{ __('layouts/partner.brand_tag') }}</span>
            </a>

            <div class="adm-nav-group">{{ $partnerStore?->name ?? __('layouts/partner.your_store') }}</div>
            <a href="{{ route('partner.dashboard') }}" class="adm-link {{ active_route('partner.dashboard') }}">
                <x-icon name="grid" :size="17" /> {{ __('layouts/partner.dashboard') }}
            </a>
            <a href="{{ route('partner.products.index') }}" class="adm-link {{ active_route('partner.products.*') }}">
                <x-icon name="bag" :size="17" /> {{ __('layouts/partner.catalog') }}
            </a>
            <a href="{{ route('partner.orders.index') }}" class="adm-link {{ active_route('partner.orders.*') }}">
                <x-icon name="clipboard" :size="17" /> {{ __('layouts/partner.orders') }}
            </a>

            @if($partnerStore)
                <div class="adm-nav-group">{{ __('layouts/partner.store_status') }}</div>
                <div class="adm-partner-status">
                    <span class="badge badge-{{ $partnerStore->isApproved() ? 'teal' : ($partnerStore->isPending() ? 'amber' : 'rose') }}">
                        {{ $partnerStore->statusLabel() }}
                    </span>
                    <span class="adm-small adm-muted">{{ $partnerStore->typeLabel() }}</span>
                </div>
            @endif

            <div class="adm-sidebar-footer">
                <a href="{{ route('subscriptions.index') }}" class="adm-link" style="margin: 0;">
                    <x-icon name="crown" :size="16" /> {{ __('layouts/partner.quickpass_plans') }}
                </a>
                <a href="{{ route('home') }}" class="adm-link" style="margin: 0;">
                    <x-icon name="arrow-right" :size="16" /> {{ __('layouts/partner.view_storefront') }}
                </a>
            </div>
        </aside>

        <div class="adm-backdrop" data-admin-backdrop></div>

        <div class="adm-main">
            <header class="adm-topbar">
                <div class="adm-topbar-left">
                    <button type="button" class="adm-menu-btn" data-admin-toggle aria-label="{{ __('layouts/partner.toggle_navigation') }}">
                        <x-icon name="menu" :size="19" />
                    </button>
                    <div style="min-width: 0;">
                        <div class="adm-topbar-crumb">{{ __('layouts/partner.crumb', ['store' => $partnerStore?->name ?? __('layouts/partner.store_fallback')]) }} / @yield('section', __('layouts/partner.dashboard'))</div>
                        <div class="adm-topbar-title">@yield('heading', __('layouts/partner.default_heading'))</div>
                    </div>
                </div>

                <div class="adm-topbar-right">
                    @if($partnerStore)
                        <span class="adm-store-chip">
                            <x-icon name="store" :size="15" /> {{ $partnerStore->name }}
                        </span>
                    @endif

                    <x-language-switcher />

                    <button type="button" class="adm-theme-toggle" data-theme-toggle aria-label="{{ __('layouts/partner.toggle_dark_mode') }}" title="{{ __('layouts/partner.toggle_dark_mode') }}">
                        <span class="theme-icon-light"><x-icon name="sun" :size="17" /></span>
                        <span class="theme-icon-dark"><x-icon name="moon" :size="17" /></span>
                    </button>

                    <div class="adm-user-chip">
                        <span class="adm-avatar">{{ auth()->user()?->initials }}</span>
                        <span class="adm-user-meta">
                            <strong>{{ auth()->user()?->name }}</strong>
                            <span>{{ __('layouts/partner.store_partner') }}</span>
                        </span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">{{ __('layouts/partner.sign_out') }}</button>
                    </form>
                </div>
            </header>

            <main class="adm-content">
                @if(session('success'))
                    <div class="adm-alert adm-alert-success" role="status">
                        <span>{{ session('success') }}</span>
                        <button type="button" class="adm-alert-close" data-dismiss aria-label="{{ __('layouts/partner.dismiss') }}"><x-icon name="close" :size="15" /></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="adm-alert adm-alert-error" role="alert">
                        <span>{{ session('error') }}</span>
                        <button type="button" class="adm-alert-close" data-dismiss aria-label="{{ __('layouts/partner.dismiss') }}"><x-icon name="close" :size="15" /></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="adm-alert adm-alert-error" role="alert">
                        <span>{{ __('layouts/partner.check_fields') }}</span>
                        <button type="button" class="adm-alert-close" data-dismiss aria-label="{{ __('layouts/partner.dismiss') }}"><x-icon name="close" :size="15" /></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('assets/js/admin.js') }}"></script>
</body>
</html>
