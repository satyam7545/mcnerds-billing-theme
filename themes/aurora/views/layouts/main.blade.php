<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @php($website_settings = app(App\Settings\WebsiteSettings::class))
    @php($general_settings = app(App\Settings\GeneralSettings::class))
    @php($discord_settings = app(App\Settings\DiscordSettings::class))
    @use('App\Constants\PermissionGroups')
    @php($auroraSettings = \App\Support\AuroraTheme::get())
    @include('partials.custom-tokens')

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta content="{{ $website_settings->seo_title }}" property="og:title">
    <meta content="{{ $website_settings->seo_description }}" property="og:description">
    <meta content="{{ $auroraSettings['resolved_logo'] }}" property="og:image">

    <title>{{ $auroraSettings['brand_name'] }}</title>
    <link rel="icon" href="{{ $auroraSettings['resolved_favicon'] }}" type="image/x-icon">

    <script src="{{ asset('plugins/alpinejs/3.12.0_cdn.min.js') }}" defer></script>

    <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/summernote/summernote-bs4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">

    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="preload" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}" as="style"
          onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    </noscript>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('plugins/tinymce/js/tinymce/tinymce.min.js') }}"></script>
    <style>
        #userDropdown.dropdown-toggle::after {
            display: none !important;
        }
        [x-cloak] { display: none !important; }
    </style>

    @vite('themes/default/sass/app.scss')
    <link rel="stylesheet" href="{{ asset('themes/aurora/css/aurora-theme.css') }}">
    @if (Request::routeIs('admin.*'))
        <link rel="stylesheet" href="{{ asset('themes/aurora/css/aurora-admin.css') }}">
    @endif
    <script src="{{ asset('themes/aurora/js/aurora.js') }}" defer></script>
</head>

<body class="sidebar-mini layout-fixed dark-mode aurora-layout-{{ $auroraSettings['resolved_layout'] }}" style="height: auto;">
<div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header sticky-top navbar navbar-expand navbar-dark">
        <ul class="navbar-nav align-items-center">
            @if ($auroraSettings['resolved_layout'] === 'sidebar')
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button" aria-label="Toggle sidebar">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
            @else
                <li class="nav-item mr-2">
                    <a href="{{ route('home') }}" class="nav-link d-flex align-items-center" style="gap: 8px;">
                        <img width="24" height="24" src="{{ $auroraSettings['resolved_icon'] }}" alt="{{ $auroraSettings['brand_name'] }}" class="rounded-circle">
                        <strong>{{ $auroraSettings['brand_name'] }}</strong>
                    </a>
                </li>
            @endif
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('home') }}" class="nav-link @if (Request::routeIs('home')) active @endif">
                    <i class="mr-1 fas fa-home"></i>{{ __('Home') }}
                </a>
            </li>
            @foreach ($useful_links as $link)
                <li class="nav-item d-none d-md-inline-block">
                    <a href="{{ $link->link }}" class="nav-link" target="_blank" rel="noopener">
                        <i class="{{ $link->icon }} mr-1"></i> {{ $link->title }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="aurora-topnav-links">
            <a href="{{ route('home') }}" class="nav-link @if (Request::routeIs('home')) active @endif">{{ __('Dashboard') }}</a>
            <a href="{{ route('servers.index') }}" class="nav-link @if (Request::routeIs('servers.*')) active @endif">{{ __('Servers') }}</a>
            @if (config('app.env') == 'local' || $general_settings->store_enabled)
                <a href="{{ route('store.index') }}" class="nav-link @if (Request::routeIs('store.*') || Request::routeIs('checkout')) active @endif">{{ __('Store') }}</a>
            @endif
            @if (app(App\Settings\TicketSettings::class)->enabled)
                @canany(PermissionGroups::TICKET_PERMISSIONS)
                    <a href="{{ route('ticket.index') }}" class="nav-link @if (Request::routeIs('ticket.*')) active @endif">{{ __('Support') }}</a>
                @endcanany
            @endif
            @canany(PermissionGroups::OVERVIEW_PERMISSIONS)
                <a href="{{ route('admin.overview.index') }}" class="nav-link @if (Request::routeIs('admin.*')) active @endif">{{ __('Admin') }}</a>
            @endcanany
        </div>

        <ul class="ml-auto navbar-nav align-items-center aurora-navbar-cluster">
            @if (!empty($auroraSettings['enable_command_palette']))
                <li class="nav-item d-none d-sm-inline-block">
                    <button type="button" class="aurora-cmdk-trigger" data-aurora-cmdk-open aria-label="Open command palette">
                        <i class="fas fa-search"></i>
                        <span>{{ __('Search') }}</span>
                        <span class="aurora-kbd">Ctrl K</span>
                    </button>
                </li>
            @endif

            <li class="nav-item dropdown">
                <a class="nav-link aurora-credits-pill" href="#" id="creditsDropdown" role="button" data-toggle="dropdown"
                   aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-coins text-info"></i>
                    <span>{{ Currency::formatForDisplay(Auth::user()->credits) }}</span>
                    <span class="aurora-credits-pill__unit d-none d-md-inline">{{ $general_settings->credits_display_name }}</span>
                </a>
                <div class="shadow dropdown-menu dropdown-menu-right animated--grow-in" aria-labelledby="creditsDropdown">
                    <a class="dropdown-item" href="{{ route('store.index') }}">
                        <i class="mr-2 fas fa-coins fa-sm fa-fw text-muted"></i>
                        {{ __('Store') }}
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" data-toggle="modal" data-target="#redeemVoucherModal" href="javascript:void(0)">
                        <i class="mr-2 fas fa-money-check-alt fa-sm fa-fw text-muted"></i>
                        {{ __('Redeem code') }}
                    </a>
                </div>
            </li>

            <li class="nav-item">
                <button type="button" class="aurora-icon-btn aurora-theme-toggle" data-aurora-theme-toggle aria-label="Toggle color mode">
                    <i class="fas fa-sun"></i>
                </button>
            </li>

            <li class="nav-item">
                <a href="{{ route('notifications.index') }}" class="aurora-icon-btn position-relative" aria-label="{{ __('Notifications') }}">
                    <i class="fas fa-bell"></i>
                    @if (Auth::user()->unreadNotifications->count() != 0)
                        <span class="aurora-notif-dot" aria-hidden="true"></span>
                    @endif
                </a>
            </li>

            <li class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle no-arrow aurora-user-pill" href="#" id="userDropdown" role="button"
                   data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img width="26" height="26" class="rounded-circle"
                         src="{{ Auth::user()->getAvatar() }}" alt="{{ Auth::user()->name }}">
                    <span class="d-none d-md-inline aurora-user-pill__name">{{ Auth::user()->name }}</span>
                    @if (Auth::user()->unreadNotifications->count() != 0)
                        <span class="aurora-user-pill__count">{{ Auth::user()->unreadNotifications->count() }}</span>
                    @endif
                </a>
                <div class="shadow dropdown-menu dropdown-menu-right animated--grow-in" aria-labelledby="userDropdown">
                    <a class="dropdown-item" href="{{ route('profile.index') }}">
                        <i class="mr-2 fas fa-user fa-sm fa-fw text-muted"></i>
                        {{ __('Profile') }}
                    </a>
                    <a class="dropdown-item position-relative" href="{{ route('notifications.index') }}">
                        <i class="mr-2 fas fa-bell fa-sm fa-fw text-muted"></i>
                        {{ __('Notifications') }}
                        @if (Auth::user()->unreadNotifications->count() != 0)
                            <span class="badge badge-warning ml-2">{{ Auth::user()->unreadNotifications->count() }}</span>
                        @endif
                    </a>
                    <a class="dropdown-item" href="{{ route('preferences.index') }}">
                        <i class="mr-2 fas fa-cog fa-sm fa-fw text-muted"></i>
                        {{ __('Preferences') }}
                    </a>
                    @if (session()->get('previousUser'))
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ route('users.logbackin') }}">
                            <i class="mr-2 fas fa-sign-in-alt fa-sm fa-fw text-muted"></i>
                            {{ __('Log back in') }}
                        </a>
                    @endif
                    <div class="dropdown-divider"></div>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="mr-2 fas fa-sign-out-alt fa-sm fa-fw text-muted"></i>
                            {{ __('Logout') }}
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-open sidebar-dark-primary elevation-4">
        <a href="{{ route('home') }}" class="brand-link">
            <img width="34" height="34" src="{{ $auroraSettings['resolved_icon'] }}" alt="{{ $auroraSettings['brand_name'] }} Logo"
                 class="brand-image img-circle" style="object-fit: cover;">
            <span class="brand-text">{{ $auroraSettings['brand_name'] }}</span>
        </a>

        <div class="sidebar" style="overflow-y: auto">
            <nav class="my-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link @if (Request::routeIs('home')) active @endif">
                            <i class="nav-icon fa fa-home"></i>
                            <p>{{ __('Dashboard') }}</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('servers.index') }}" class="nav-link @if (Request::routeIs('servers.*')) active @endif">
                            <i class="nav-icon fa fa-server"></i>
                            <p>
                                {{ __('Servers') }}
                                <span class="badge badge-info right">{{ Auth::user()->servers()->count() }} / {{ Auth::user()->server_limit }}</span>
                            </p>
                        </a>
                    </li>

                    @if (config('app.env') == 'local' || $general_settings->store_enabled)
                        <li class="nav-item">
                            <a href="{{ route('store.index') }}" class="nav-link @if (Request::routeIs('store.*') || Request::routeIs('checkout')) active @endif">
                                <i class="nav-icon fa fa-coins"></i>
                                <p>{{ __('Store') }}</p>
                            </a>
                        </li>
                    @endif

                    @php($ticket_enabled = app(App\Settings\TicketSettings::class)->enabled)
                    @if ($ticket_enabled)
                        @canany(PermissionGroups::TICKET_PERMISSIONS)
                            <li class="nav-item">
                                <a href="{{ route('ticket.index') }}" class="nav-link @if (Request::routeIs('ticket.*')) active @endif">
                                    <i class="nav-icon fas fa-ticket-alt"></i>
                                    <p>{{ __('Support Ticket') }}</p>
                                </a>
                            </li>
                        @endcanany
                    @endif

                    @canany(array_merge(
                        PermissionGroups::OVERVIEW_PERMISSIONS,
                        PermissionGroups::TICKET_ADMIN_PERMISSIONS,
                        PermissionGroups::TICKET_BLACKLIST_PERMISSIONS,
                        PermissionGroups::ROLES_PERMISSIONS,
                        PermissionGroups::SETTINGS_PERMISSIONS,
                        PermissionGroups::API_PERMISSIONS,
                        PermissionGroups::USERS_PERMISSIONS,
                        PermissionGroups::SERVERS_PERMISSIONS,
                        PermissionGroups::PRODUCTS_PERMISSIONS,
                        PermissionGroups::STORE_PERMISSIONS,
                        PermissionGroups::VOUCHERS_PERMISSIONS,
                        PermissionGroups::PARTNERS_PERMISSIONS,
                        PermissionGroups::COUPONS_PERMISSIONS,
                        PermissionGroups::USEFUL_LINKS_PERMISSIONS,
                        PermissionGroups::PAYMENTS_PERMISSIONS,
                        PermissionGroups::LOGS_PERMISSIONS
                    ))
                        <li class="nav-header">{{ __('Administration') }}</li>
                    @endcanany

                    @canany(PermissionGroups::OVERVIEW_PERMISSIONS)
                        <li class="nav-item">
                            <a href="{{ route('admin.overview.index') }}" class="nav-link @if (Request::routeIs('admin.overview.*')) active @endif">
                                <i class="nav-icon fa fa-home"></i>
                                <p>{{ __('Overview') }}</p>
                            </a>
                        </li>
                    @endcanany

                    @canany(PermissionGroups::TICKET_ADMIN_PERMISSIONS)
                        <li class="nav-item">
                            <a href="{{ route('admin.ticket.index') }}" class="nav-link @if (Request::routeIs('admin.ticket.index')) active @endif">
                                <i class="nav-icon fas fa-ticket-alt"></i>
                                <p>{{ __('Ticket List') }}</p>
                            </a>
                        </li>
                    @endcanany

                    @canany(PermissionGroups::TICKET_BLACKLIST_PERMISSIONS)
                        <li class="nav-item">
                            <a href="{{ route('admin.ticket.blacklist') }}" class="nav-link @if (Request::routeIs('admin.ticket.blacklist')) active @endif">
                                <i class="nav-icon fas fa-user-times"></i>
                                <p>{{ __('Ticket Blacklist') }}</p>
                            </a>
                        </li>
                    @endcanany

                    @canany(PermissionGroups::ROLES_PERMISSIONS)
                        <li class="nav-item">
                            <a href="{{ route('admin.roles.index') }}" class="nav-link @if (Request::routeIs('admin.roles.*')) active @endif">
                                <i class="nav-icon fa fa-user-check"></i>
                                <p>{{ __('Role Management') }}</p>
                            </a>
                        </li>
                    @endcanany

                    @canany(PermissionGroups::SETTINGS_PERMISSIONS)
                        <li class="nav-item">
                            <a href="{{ route('admin.settings.index') . '#icons' }}" class="nav-link @if (Request::routeIs('admin.settings.*')) active @endif">
                                <i class="nav-icon fas fa-tools"></i>
                                <p>{{ __('Settings') }}</p>
                            </a>
                        </li>
                        @if (Route::has('admin.aurora.index'))
                            <li class="nav-item">
                                <a href="{{ route('admin.aurora.index') }}" class="nav-link @if (Request::routeIs('admin.aurora.*')) active @endif">
                                    <i class="nav-icon fas fa-palette"></i>
                                    <p>{{ __('Aurora Appearance') }}</p>
                                </a>
                            </li>
                        @endif
                    @endcanany

                    @canany(PermissionGroups::API_PERMISSIONS)
                        <li class="nav-item">
                            <a href="{{ route('admin.api.index') }}" class="nav-link @if (Request::routeIs('admin.api.*')) active @endif">
                                <i class="nav-icon fa fa-gamepad"></i>
                                <p>{{ __('Application API') }}</p>
                            </a>
                        </li>
                    @endcanany

                    @canany(array_merge(
                        PermissionGroups::USERS_PERMISSIONS,
                        PermissionGroups::SERVERS_PERMISSIONS,
                        PermissionGroups::PRODUCTS_PERMISSIONS
                    ))
                        <li class="nav-header">{{ __('Management') }}</li>
                    @endcanany

                    @canany(PermissionGroups::USERS_PERMISSIONS)
                        <li class="nav-item">
                            <a href="{{ route('admin.users.index') }}" class="nav-link @if (Request::routeIs('admin.users.*')) active @endif">
                                <i class="nav-icon fas fa-users"></i>
                                <p>{{ __('Users') }}</p>
                            </a>
                        </li>
                    @endcanany

                    @canany(PermissionGroups::SERVERS_PERMISSIONS)
                        <li class="nav-item">
                            <a href="{{ route('admin.servers.index') }}" class="nav-link @if (Request::routeIs('admin.servers.*')) active @endif">
                                <i class="nav-icon fas fa-server"></i>
                                <p>{{ __('Servers') }}</p>
                            </a>
                        </li>
                    @endcanany

                    @canany(PermissionGroups::PRODUCTS_PERMISSIONS)
                        <li class="nav-item">
                            <a href="{{ route('admin.products.index') }}" class="nav-link @if (Request::routeIs('admin.products.*')) active @endif">
                                <i class="nav-icon fas fa-sliders-h"></i>
                                <p>{{ __('Products') }}</p>
                            </a>
                        </li>
                    @endcanany

                    @canany(PermissionGroups::STORE_PERMISSIONS)
                        <li class="nav-item">
                            <a href="{{ route('admin.store.index') }}" class="nav-link @if (Request::routeIs('admin.store.*')) active @endif">
                                <i class="nav-icon fas fa-shopping-basket"></i>
                                <p>{{ __('Store') }}</p>
                            </a>
                        </li>
                    @endcanany

                    @canany(PermissionGroups::VOUCHERS_PERMISSIONS)
                        <li class="nav-item">
                            <a href="{{ route('admin.vouchers.index') }}" class="nav-link @if (Request::routeIs('admin.vouchers.*')) active @endif">
                                <i class="nav-icon fas fa-money-check-alt"></i>
                                <p>{{ __('Vouchers') }}</p>
                            </a>
                        </li>
                    @endcanany

                    @canany(PermissionGroups::PARTNERS_PERMISSIONS)
                        <li class="nav-item">
                            <a href="{{ route('admin.partners.index') }}" class="nav-link @if (Request::routeIs('admin.partners.*')) active @endif">
                                <i class="nav-icon fas fa-handshake"></i>
                                <p>{{ __('Partners') }}</p>
                            </a>
                        </li>
                    @endcanany

                    @canany(PermissionGroups::COUPONS_PERMISSIONS)
                        <li class="nav-item">
                            <a href="{{ route('admin.coupons.index') }}" class="nav-link @if (Request::routeIs('admin.coupons.*')) active @endif">
                                <i class="nav-icon fas fa-ticket-alt"></i>
                                <p>{{ __('Coupons') }}</p>
                            </a>
                        </li>
                    @endcanany

                    @canany(PermissionGroups::USEFUL_LINKS_PERMISSIONS)
                        <li class="nav-header">{{ __('Other') }}</li>
                        <li class="nav-item">
                            <a href="{{ route('admin.usefullinks.index') }}" class="nav-link @if (Request::routeIs('admin.usefullinks.*')) active @endif">
                                <i class="nav-icon fas fa-link"></i>
                                <p>{{ __('Useful Links') }}</p>
                            </a>
                        </li>
                    @endcanany

                    @canany(array_merge(
                        PermissionGroups::PAYMENTS_PERMISSIONS,
                        PermissionGroups::LOGS_PERMISSIONS
                    ))
                        <li class="nav-header">{{ __('Logs') }}</li>
                    @endcanany

                    @canany(PermissionGroups::PAYMENTS_PERMISSIONS)
                        <li class="nav-item">
                            <a href="{{ route('admin.payments.index') }}" class="nav-link @if (Request::routeIs('admin.payments.*')) active @endif">
                                <i class="nav-icon fas fa-money-bill-wave"></i>
                                <p>
                                    {{ __('Payments') }}
                                    <span class="badge badge-success right">{{ \App\Models\Payment::count() }}</span>
                                </p>
                            </a>
                        </li>
                    @endcanany

                    @canany(PermissionGroups::LOGS_PERMISSIONS)
                        <li class="nav-item">
                            <a href="{{ route('admin.activitylogs.index') }}" class="nav-link @if (Request::routeIs('admin.activitylogs.*')) active @endif">
                                <i class="nav-icon fas fa-clipboard-list"></i>
                                <p>{{ __('Activity Logs') }}</p>
                            </a>
                        </li>
                    @endcanany
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        @yield('content')
        @include('modals.redeem_voucher_modal')
    </div>

    <footer class="main-footer d-flex justify-content-between align-items-center flex-wrap">
        <div class="d-inline-block">
            @if (!empty($auroraSettings['footer_text']))
                {{ $auroraSettings['footer_text'] }}
            @else
                Copyright &copy; {{ date('Y') }} <a href="{{ url('/') }}"><b>{{ $auroraSettings['brand_name'] }}</b></a>.
                All rights reserved.
                Powered by <a href="https://CtrlPanel.gg"><b>CtrlPanel</b></a>.
            @endif
        </div>

        @if ($website_settings->show_imprint || $website_settings->show_privacy || $website_settings->show_tos)
            <div class="d-none d-sm-inline-block">
                @if ($website_settings->show_imprint)
                    <a target="_blank" href="{{ route('terms', 'imprint') }}"><strong>{{ __('Imprint') }}</strong></a>
                @endif
                @if ($website_settings->show_imprint && $website_settings->show_privacy || $website_settings->show_imprint && $website_settings->show_tos)
                    |
                @endif
                @if ($website_settings->show_privacy)
                    <a target="_blank" href="{{ route('terms', 'privacy') }}"><strong>{{ __('Privacy') }}</strong></a>
                @endif
                @if ($website_settings->show_privacy && $website_settings->show_tos)
                    |
                @endif
                @if ($website_settings->show_tos)
                    <a target="_blank" href="{{ route('terms', 'tos') }}"><strong>{{ __('Terms of Service') }}</strong></a>
                @endif
            </div>
        @endif
    </footer>

    <!-- Mobile Bottom Navigation -->
    <nav class="aurora-bottom-nav" aria-label="Mobile navigation">
        <a href="{{ route('home') }}" class="aurora-bottom-nav__item @if (Request::routeIs('home')) is-active @endif">
            <i class="fas fa-home"></i>
            <span>{{ __('Home') }}</span>
        </a>
        <a href="{{ route('servers.index') }}" class="aurora-bottom-nav__item @if (Request::routeIs('servers.*')) is-active @endif">
            <i class="fas fa-server"></i>
            <span>{{ __('Servers') }}</span>
        </a>
        @if (config('app.env') == 'local' || $general_settings->store_enabled)
            <a href="{{ route('store.index') }}" class="aurora-bottom-nav__item @if (Request::routeIs('store.*') || Request::routeIs('checkout')) is-active @endif">
                <i class="fas fa-coins"></i>
                <span>{{ __('Store') }}</span>
            </a>
        @else
            <a href="{{ route('profile.index') }}" class="aurora-bottom-nav__item @if (Request::routeIs('profile.*')) is-active @endif">
                <i class="fas fa-user"></i>
                <span>{{ __('Profile') }}</span>
            </a>
        @endif
        <button type="button" class="aurora-bottom-nav__item" data-aurora-drawer-open>
            <i class="fas fa-bars"></i>
            <span>{{ __('Menu') }}</span>
        </button>
    </nav>

    <!-- Mobile Slide-Out Drawer -->
    <div id="auroraDrawerBackdrop" class="aurora-drawer-backdrop"></div>
    <aside id="auroraDrawer" class="aurora-drawer" aria-hidden="true" aria-label="Full navigation menu">
        <div class="aurora-drawer__header">
            <div class="d-flex align-items-center" style="gap: 10px;">
                <img width="28" height="28" src="{{ $auroraSettings['resolved_icon'] }}" alt="{{ $auroraSettings['brand_name'] }}" class="rounded-circle">
                <strong>{{ $auroraSettings['brand_name'] }}</strong>
            </div>
            <button type="button" class="btn btn-sm btn-secondary" data-aurora-drawer-close aria-label="Close menu">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <a href="{{ route('home') }}" class="aurora-drawer__link @if (Request::routeIs('home')) is-active @endif">
            <i class="fas fa-home fa-fw"></i> {{ __('Dashboard') }}
        </a>
        <a href="{{ route('servers.index') }}" class="aurora-drawer__link @if (Request::routeIs('servers.*')) is-active @endif">
            <i class="fas fa-server fa-fw"></i> {{ __('Servers') }}
        </a>
        @if (config('app.env') == 'local' || $general_settings->store_enabled)
            <a href="{{ route('store.index') }}" class="aurora-drawer__link @if (Request::routeIs('store.*')) is-active @endif">
                <i class="fas fa-coins fa-fw"></i> {{ __('Store') }}
            </a>
        @endif
        @if ($ticket_enabled)
            @canany(PermissionGroups::TICKET_PERMISSIONS)
                <a href="{{ route('ticket.index') }}" class="aurora-drawer__link @if (Request::routeIs('ticket.*')) is-active @endif">
                    <i class="fas fa-ticket-alt fa-fw"></i> {{ __('Support Ticket') }}
                </a>
            @endcanany
        @endif
        <a href="{{ route('profile.index') }}" class="aurora-drawer__link @if (Request::routeIs('profile.*')) is-active @endif">
            <i class="fas fa-user fa-fw"></i> {{ __('Profile') }}
        </a>
        <a href="{{ route('preferences.index') }}" class="aurora-drawer__link @if (Request::routeIs('preferences.*')) is-active @endif">
            <i class="fas fa-cog fa-fw"></i> {{ __('Preferences') }}
        </a>

        @canany(PermissionGroups::OVERVIEW_PERMISSIONS)
            <div class="dropdown-divider my-2"></div>
            <a href="{{ route('admin.overview.index') }}" class="aurora-drawer__link @if (Request::routeIs('admin.overview.*')) is-active @endif">
                <i class="fas fa-shield-alt fa-fw"></i> {{ __('Admin Overview') }}
            </a>
        @endcanany
        @canany(PermissionGroups::SETTINGS_PERMISSIONS)
            @if (Route::has('admin.aurora.index'))
                <a href="{{ route('admin.aurora.index') }}" class="aurora-drawer__link @if (Request::routeIs('admin.aurora.*')) is-active @endif">
                    <i class="fas fa-palette fa-fw"></i> {{ __('Aurora Appearance') }}
                </a>
            @endif
        @endcanany

        <div class="mt-auto pt-3 border-top" style="border-color: var(--aurora-border) !important;">
            <button type="button" class="btn btn-secondary btn-block mb-2" data-aurora-theme-toggle>
                <i class="fas fa-sun mr-2"></i>
                <span data-aurora-theme-label>{{ __('Light mode') }}</span>
            </button>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-block">
                    <i class="fas fa-sign-out-alt mr-2"></i>{{ __('Logout') }}
                </button>
            </form>
        </div>
    </aside>

    <!-- Desktop Compact Dock (when layout_mode === 'dock') -->
    <nav class="aurora-desktop-dock" aria-label="Desktop dock">
        <a href="{{ route('home') }}" class="aurora-desktop-dock__item @if (Request::routeIs('home')) is-active @endif">
            <i class="fas fa-home"></i><span>{{ __('Dashboard') }}</span>
        </a>
        <a href="{{ route('servers.index') }}" class="aurora-desktop-dock__item @if (Request::routeIs('servers.*')) is-active @endif">
            <i class="fas fa-server"></i><span>{{ __('Servers') }}</span>
        </a>
        @if (config('app.env') == 'local' || $general_settings->store_enabled)
            <a href="{{ route('store.index') }}" class="aurora-desktop-dock__item @if (Request::routeIs('store.*') || Request::routeIs('checkout')) is-active @endif">
                <i class="fas fa-coins"></i><span>{{ __('Store') }}</span>
            </a>
        @endif
        @if ($ticket_enabled)
            @canany(PermissionGroups::TICKET_PERMISSIONS)
                <a href="{{ route('ticket.index') }}" class="aurora-desktop-dock__item @if (Request::routeIs('ticket.*')) is-active @endif">
                    <i class="fas fa-ticket-alt"></i><span>{{ __('Support') }}</span>
                </a>
            @endcanany
        @endif
        @canany(PermissionGroups::OVERVIEW_PERMISSIONS)
            <a href="{{ route('admin.overview.index') }}" class="aurora-desktop-dock__item @if (Request::routeIs('admin.*')) is-active @endif">
                <i class="fas fa-shield-alt"></i><span>{{ __('Admin') }}</span>
            </a>
        @endcanany
        <button type="button" class="aurora-desktop-dock__item" data-aurora-drawer-open>
            <i class="fas fa-bars"></i><span>{{ __('Menu') }}</span>
        </button>
    </nav>

    <!-- Command Palette (Ctrl/Cmd + K) -->
    @if (!empty($auroraSettings['enable_command_palette']))
        <div id="auroraCmdkBackdrop" class="aurora-cmdk-backdrop" role="dialog" aria-modal="true" aria-label="Command palette">
            <div class="aurora-cmdk">
                <div class="aurora-cmdk__head">
                    <i class="fas fa-search text-muted"></i>
                    <input id="auroraCmdkInput" type="text" class="aurora-cmdk__input" placeholder="{{ __('Jump to a page or action...') }}" autocomplete="off">
                    <span class="aurora-kbd">ESC</span>
                </div>
                <div id="auroraCmdkList" class="aurora-cmdk__list" role="listbox"></div>
            </div>
        </div>
        <script id="auroraCmdkData" type="application/json">@json(\App\Support\AuroraTheme::cmdkItems($general_settings, (bool) $ticket_enabled))</script>
    @endif
</div>

<script src="{{ asset('plugins/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('plugins/summernote/summernote-bs4.min.js') }}"></script>
<script src="{{ asset('plugins/select2/js/select2.min.js') }}"></script>
<script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>

<script>
    $(document).ready(function () {
        $('[data-toggle="popover"]').popover();
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });
    });

    $(document).on('alpine:init', () => {
        Alpine.magic('currency', () => {
            return {
                format: (amount) => {
                    return (amount / 1000);
                },
            }
        });
    })
</script>
<script>
    @if (Session::has('error'))
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        html: '{{ Session::get('error') }}',
    })
    @endif
    @if (Session::has('success'))
    Swal.fire({
        icon: 'success',
        title: '{{ Session::get('success') }}',
        position: 'top-end',
        showConfirmButton: false,
        toast: true,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
            toast.addEventListener('click', () => Swal.close())
        }
    })
    @endif
    @if (Session::has('info'))
    Swal.fire({
        icon: 'info',
        title: '{{ Session::get('info') }}',
        position: 'top-end',
        showConfirmButton: false,
        toast: true,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })
    @endif
    @if (Session::has('warning'))
    Swal.fire({
        icon: 'warning',
        title: '{{ Session::get('warning') }}',
        position: 'top-end',
        showConfirmButton: false,
        toast: true,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })
    @endif
</script>
</body>

</html>
