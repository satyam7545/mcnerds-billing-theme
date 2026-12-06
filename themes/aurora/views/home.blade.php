@extends('layouts.main')

@section('content')
    @php($auroraSettings = \App\Support\AuroraTheme::get())
    <section class="content-header">
        <div class="container-fluid">
            <div class="mb-2 row align-items-center">
                <div class="col-sm-6">
                    <h1>{{ __('Dashboard') }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a class="text-muted" href="{{ route('home') }}">{{ __('Dashboard') }}</a></li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if (!file_exists(base_path() . '/install.lock') && Auth::User()->hasRole('Admin'))
                <div class="callout callout-danger mb-3">
                    <h4>{{ __('The installer is not locked') }}</h4>
                    <p class="mb-2">{{ __('Create a file called "install.lock" in your dashboard root directory so settings load properly.') }}</p>
                    <a href="/install?step=7" class="btn btn-outline-danger btn-sm">{{ __('Lock installer') }}</a>
                </div>
            @endif

            @if ($general_settings->alert_enabled && !empty($general_settings->alert_message))
                <div class="alert alert-{{ $general_settings->alert_type }} mb-3" role="alert">
                    {!! $general_settings->alert_message !!}
                </div>
            @endif

            <!-- Hero Welcome Banner -->
            <div class="aurora-hero-banner mb-4">
                <div class="aurora-hero-banner__content">
                    <h2 class="aurora-hero-banner__title">{{ __('Welcome back, :name', ['name' => Auth::user()->name]) }}</h2>
                    <p class="aurora-hero-banner__sub">{{ __('Your servers, balance, and support in one place.') }}</p>
                    <div class="aurora-hero-banner__actions">
                        @if (Auth::user()->servers()->count() < Auth::user()->server_limit)
                            <a href="{{ route('servers.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-2"></i>{{ __('Create a server') }}
                            </a>
                        @else
                            <a href="{{ route('servers.index') }}" class="btn btn-primary">
                                <i class="fas fa-server mr-2"></i>{{ __('Manage servers') }}
                            </a>
                        @endif
                        @if (config('app.env') == 'local' || $general_settings->store_enabled)
                            <a href="{{ route('store.index') }}" class="btn btn-secondary">
                                <i class="fas fa-coins mr-2"></i>{{ __('Top up balance') }}
                            </a>
                        @endif
                    </div>
                </div>
                <div class="aurora-hero-banner__art" aria-hidden="true">
                    <svg viewBox="0 0 260 170" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <radialGradient id="auroraOrb" cx="50%" cy="50%" r="50%">
                                <stop offset="0%" stop-color="#22D3EE" stop-opacity="0.95"/>
                                <stop offset="65%" stop-color="#7C3AED" stop-opacity="0.85"/>
                                <stop offset="100%" stop-color="#6366F1" stop-opacity="0"/>
                            </radialGradient>
                            <linearGradient id="auroraSlab" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#231E49"/>
                                <stop offset="100%" stop-color="#110E28"/>
                            </linearGradient>
                        </defs>
                        <ellipse cx="148" cy="86" rx="98" ry="44" stroke="rgba(138, 133, 181, 0.22)" stroke-width="1"/>
                        <ellipse cx="148" cy="86" rx="68" ry="30" stroke="rgba(34, 211, 238, 0.22)" stroke-width="1"/>
                        <circle cx="52" cy="84" r="3" fill="#22D3EE"/>
                        <circle cx="242" cy="90" r="3.5" fill="#7C3AED"/>
                        <circle cx="170" cy="48" r="24" fill="url(#auroraOrb)"/>
                        <circle cx="170" cy="48" r="15" fill="#22D3EE" fill-opacity="0.22" stroke="#22D3EE" stroke-opacity="0.55" stroke-width="1"/>
                        <path d="M96 98L148 76L200 98L148 120L96 98Z" fill="url(#auroraSlab)" stroke="rgba(138, 133, 181, 0.28)" stroke-width="1"/>
                        <path d="M96 98L148 120V132L96 110V98Z" fill="#0B091D" stroke="rgba(138, 133, 181, 0.18)" stroke-width="1"/>
                        <path d="M200 98L148 120V132L200 110V98Z" fill="#151234" stroke="rgba(138, 133, 181, 0.24)" stroke-width="1"/>
                        <path d="M96 116L148 138L200 116L148 152L96 116Z" fill="url(#auroraSlab)" stroke="rgba(138, 133, 181, 0.24)" stroke-width="1"/>
                        <circle cx="164" cy="118" r="2" fill="#10B981"/>
                        <circle cx="172" cy="115" r="2" fill="#22D3EE"/>
                    </svg>
                </div>
            </div>

            <!-- 4-Card Metric Grid -->
            <div class="aurora-metrics-grid">
                <div class="aurora-metric-card">
                    <div class="aurora-metric-card__label">{{ __('Servers') }}</div>
                    <div class="aurora-metric-card__value">{{ Auth::user()->servers()->count() }}</div>
                    <div class="aurora-metric-card__sub">{{ __('of :limit slots', ['limit' => Auth::user()->server_limit]) }}</div>
                </div>

                <div class="aurora-metric-card">
                    <div class="aurora-metric-card__label">{{ $general_settings->credits_display_name }}</div>
                    <div class="aurora-metric-card__value">{{ Currency::formatForDisplay(Auth::user()->credits) }}</div>
                    <div class="aurora-metric-card__sub">{{ __('Available balance') }}</div>
                </div>

                <div class="aurora-metric-card">
                    <div class="aurora-metric-card__label">{{ __('Monthly use') }}</div>
                    <div class="aurora-metric-card__value">{{ Currency::formatForDisplay($usage ?? 0) }}</div>
                    <div class="aurora-metric-card__sub">{{ $general_settings->credits_display_name }}</div>
                </div>

                <div class="aurora-metric-card">
                    <div class="aurora-metric-card__label">{{ __('Runway') }}</div>
                    @if ($credits > 10 && $usage > 0 && isset($timeLeft))
                        <div class="aurora-metric-card__value">{{ $timeLeft['value'] }} <span class="small font-weight-normal text-muted">{{ $timeLeft['unit'] }}</span></div>
                        <div class="aurora-metric-card__sub">{{ $timeLeft['message'] }}</div>
                    @else
                        <div class="aurora-metric-card__value">&mdash;</div>
                        <div class="aurora-metric-card__sub">{{ __('No active usage') }}</div>
                    @endif
                </div>
            </div>

            <!-- Your Servers Live Preview -->
            @php($homeServers = \App\Support\AuroraTheme::homeServers(Auth::user()))
            <div class="aurora-section-head">
                <div class="aurora-section-head__title">
                    <span>{{ __('Your servers') }}</span>
                    <span class="aurora-count-pill">{{ Auth::user()->servers()->count() }}</span>
                </div>
                <a href="{{ route('servers.index') }}" class="aurora-section-head__link">
                    {{ __('Manage all') }} <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

            @if ($homeServers->count())
                <div class="aurora-home-servers-grid mb-4">
                    @foreach ($homeServers as $server)
                        @php($prod = $server->product)
                        <div class="card aurora-server-preview mb-0">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3" style="gap: 10px;">
                                    <div class="min-w-0">
                                        <a href="{{ route('servers.show', ['server' => $server->id]) }}" class="aurora-server-preview__name text-truncate d-block">
                                            {{ $server->name }}
                                        </a>
                                        <div class="small text-muted text-truncate">{{ $prod ? $prod->name : __('Custom Server') }}</div>
                                    </div>
                                    @if ($server->suspended)
                                        <span class="badge badge-danger"><span class="aurora-status-dot aurora-status-dot--danger"></span>{{ __('Suspended') }}</span>
                                    @else
                                        <span class="badge badge-success"><span class="aurora-status-dot aurora-status-dot--success"></span>{{ __('Active') }}</span>
                                    @endif
                                </div>

                                <div class="aurora-resource-list">
                                    <div class="aurora-resource-row">
                                        <span class="aurora-resource-row__label">{{ __('CPU') }}</span>
                                        <div class="aurora-resource-bar"><span style="width: {{ min(100, max(20, (int) (($prod->cpu ?? 100) / 4))) }}%;"></span></div>
                                        <span class="aurora-resource-row__val tabular-nums">{{ $prod ? $prod->cpu . '%' : '—' }}</span>
                                    </div>
                                    <div class="aurora-resource-row">
                                        <span class="aurora-resource-row__label">{{ __('RAM') }}</span>
                                        <div class="aurora-resource-bar"><span style="width: {{ min(100, max(22, (int) (($prod->memory ?? 1024) / 82))) }}%;"></span></div>
                                        <span class="aurora-resource-row__val tabular-nums">{{ $prod ? $prod->memory . ' MB' : '—' }}</span>
                                    </div>
                                    <div class="aurora-resource-row">
                                        <span class="aurora-resource-row__label">{{ __('Disk') }}</span>
                                        <div class="aurora-resource-bar"><span style="width: {{ min(100, max(25, (int) (($prod->disk ?? 5120) / 200))) }}%;"></span></div>
                                        <span class="aurora-resource-row__val tabular-nums">{{ $prod ? $prod->disk . ' MB' : '—' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="card mb-4">
                    <div class="card-body d-flex flex-wrap justify-content-between align-items-center" style="gap: 12px;">
                        <div>
                            <div class="font-weight-bold mb-1">{{ __('No servers deployed yet') }}</div>
                            <div class="small text-muted">{{ __('Launch your first server in seconds using your available credits.') }}</div>
                        </div>
                        <a href="{{ route('servers.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus mr-2"></i>{{ __('Create a server') }}
                        </a>
                    </div>
                </div>
            @endif

            <div class="row">
                <div class="col-lg-7">
                    @if ($website_settings->motd_enabled)
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title"><i class="mr-2 fas fa-bullhorn"></i>{{ $auroraSettings['brand_name'] }}</h3>
                            </div>
                            <div class="card-body aurora-motd-body">
                                {!! $website_settings->motd_message !!}
                            </div>
                        </div>
                    @endif

                    @if ($website_settings->useful_links_enabled)
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title"><i class="mr-2 fas fa-link"></i>{{ __('Useful Links') }}</h3>
                            </div>
                            <div class="card-body">
                                @if ($useful_links_dashboard->count())
                                    @foreach ($useful_links_dashboard as $useful_link)
                                        <div class="p-3 mb-2 rounded" style="background: var(--aurora-surface-subtle); border: 1px solid var(--aurora-border);">
                                            <h5 class="h6 mb-1">
                                                <a class="text-decoration-none" target="_blank" rel="noopener" href="{{ $useful_link->link }}">
                                                    <i class="{{ $useful_link->icon }} mr-2"></i>{{ $useful_link->title }}
                                                </a>
                                            </h5>
                                            <div class="small text-muted">{!! $useful_link->description !!}</div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-center py-3 text-muted">
                                        <i class="fas fa-link mb-2 d-block"></i>
                                        {{ __('No useful links available') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title"><i class="mr-2 fas fa-history"></i>{{ __('Recent activity') }}</h3>
                        </div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush">
                                @if (Auth::user()->actions()->count())
                                    @foreach (Auth::user()->actions()->take(8)->orderBy('created_at', 'desc')->get() as $log)
                                        <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center" style="border-color: var(--aurora-border) !important;">
                                            <span>
                                                @if (str_starts_with($log->description, 'created'))
                                                    <i class="mr-2 fas text-success fa-plus"></i>
                                                @elseif (str_starts_with($log->description, 'redeemed'))
                                                    <i class="mr-2 fas text-success fa-money-check-alt"></i>
                                                @elseif (str_starts_with($log->description, 'deleted'))
                                                    <i class="mr-2 fas text-danger fa-times"></i>
                                                @elseif (str_starts_with($log->description, 'gained'))
                                                    <i class="mr-2 fas text-success fa-money-bill"></i>
                                                @elseif (str_starts_with($log->description, 'updated'))
                                                    <i class="mr-2 fas text-info fa-pen"></i>
                                                @endif
                                                {{ explode('\\', $log->subject_type)[2] ?? '' }} {{ ucfirst($log->description) }}
                                            </span>
                                            <small class="text-muted tabular-nums">{{ $log->created_at->diffForHumans() }}</small>
                                        </li>
                                    @endforeach
                                @else
                                    <li class="list-group-item bg-transparent text-center py-4 text-muted">
                                        <i class="fas fa-history mb-2 d-block"></i>
                                        <div>{{ __('No activity logs available') }}</div>
                                        <small>{{ __('Purchases, servers, and profile changes will appear here.') }}</small>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    @if ($referral_settings->enabled)
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title"><i class="mr-2 fas fa-handshake"></i>{{ __('Partner program') }}</h3>
                            </div>
                            <div class="card-body">
                                @if (Auth::user()->can('user.referral'))
                                    <p class="small text-muted mb-2">{{ __('Your referral URL') }}</p>
                                    <button type="button" id="RefLink" onmouseover="hoverIn()" onmouseout="hoverOut()" onclick="onClickCopy()"
                                            class="btn btn-secondary btn-block mb-3">
                                        {{ __('Click to copy') }}
                                    </button>
                                    <div class="d-flex justify-content-between small py-2 border-bottom" style="border-color: var(--aurora-border) !important;">
                                        <span class="text-muted">{{ __('Referred users') }}</span>
                                        <strong class="tabular-nums">{{ $numberOfReferrals }}</strong>
                                    </div>
                                    @if ($partnerDiscount)
                                        <div class="d-flex justify-content-between small py-2 border-bottom" style="border-color: var(--aurora-border) !important;">
                                            <span class="text-muted">{{ __('Your discount') }}</span>
                                            <strong class="tabular-nums">{{ $partnerDiscount->partner_discount }}%</strong>
                                        </div>
                                        <div class="d-flex justify-content-between small py-2 border-bottom" style="border-color: var(--aurora-border) !important;">
                                            <span class="text-muted">{{ __('Reward per registered user') }}</span>
                                            <strong class="tabular-nums">{{ Currency::formatForDisplay($referral_settings->reward) }}</strong>
                                        </div>
                                        <div class="d-flex justify-content-between small py-2">
                                            <span class="text-muted">{{ __('Commission') }}</span>
                                            <strong class="tabular-nums">{{ $partnerDiscount->referral_system_commission == -1 ? $referral_settings->percentage : $partnerDiscount->referral_system_commission }}%</strong>
                                        </div>
                                    @else
                                        @if (in_array($referral_settings->mode, ['sign-up', 'both']))
                                            <div class="d-flex justify-content-between small py-2 border-bottom" style="border-color: var(--aurora-border) !important;">
                                                <span class="text-muted">{{ __('Reward per registered user') }}</span>
                                                <strong class="tabular-nums">{{ Currency::formatForDisplay($referral_settings->reward) }}</strong>
                                            </div>
                                        @endif
                                        @if (in_array($referral_settings->mode, ['commission', 'both']))
                                            <div class="d-flex justify-content-between small py-2">
                                                <span class="text-muted">{{ __('Commission') }}</span>
                                                <strong class="tabular-nums">{{ $referral_settings->percentage }}%</strong>
                                            </div>
                                        @endif
                                    @endif
                                @else
                                    <span class="badge badge-warning">
                                        <i class="mr-2 fa fa-user-check"></i>{{ __('Make a purchase to reveal your referral URL') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Next step') }}</h3>
                        </div>
                        <div class="card-body">
                            <p class="small text-muted mb-3">{{ __('Create a server or top up your balance.') }}</p>
                            <div class="d-flex flex-wrap" style="gap: 10px;">
                                <a href="{{ route('servers.index') }}" class="btn btn-primary">
                                    <i class="fas fa-server mr-2"></i>{{ __('Servers') }}
                                </a>
                                @if (config('app.env') == 'local' || $general_settings->store_enabled)
                                    <a href="{{ route('store.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-coins mr-2"></i>{{ __('Store') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        var refEl = document.getElementById('RefLink');
        if (refEl) {
            var originalText = refEl.innerText;
            var link = @json(route('register') . '?ref=' . Auth::user()->referral_code);
            var timeoutID;

            window.hoverIn = function () {
                refEl.innerText = link;
                timeoutID = setTimeout(function () {
                    refEl.innerText = originalText;
                }, 2000);
            };

            window.hoverOut = function () {
                refEl.innerText = originalText;
                clearTimeout(timeoutID);
            };

            window.onClickCopy = function () {
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(link).then(function () {
                        Swal.fire({
                            icon: 'success',
                            title: '{{ __('URL copied to clipboard') }}',
                            position: 'top-end',
                            showConfirmButton: false,
                            toast: true,
                            timer: 1500,
                            timerProgressBar: true
                        });
                    });
                }
            };
        }
    </script>
@endsection
