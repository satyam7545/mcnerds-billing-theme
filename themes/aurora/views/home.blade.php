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

            <!-- 4-Card Metric Grid -->
            <div class="aurora-metrics-grid">
                <div class="aurora-metric-card">
                    <div class="aurora-metric-card__head">
                        <div class="aurora-metric-card__label">{{ __('Servers') }}</div>
                        <span class="aurora-metric-card__icon aurora-metric-card__icon--violet" aria-hidden="true"><i class="fas fa-server"></i></span>
                    </div>
                    <div class="aurora-metric-card__value">{{ Auth::user()->servers()->count() }}</div>
                    <div class="aurora-metric-card__sub">{{ __('of :limit slots', ['limit' => Auth::user()->server_limit]) }}</div>
                </div>

                <div class="aurora-metric-card">
                    <div class="aurora-metric-card__head">
                        <div class="aurora-metric-card__label">{{ $general_settings->credits_display_name }}</div>
                        <span class="aurora-metric-card__icon aurora-metric-card__icon--cyan" aria-hidden="true"><i class="fas fa-coins"></i></span>
                    </div>
                    <div class="aurora-metric-card__value">{{ Currency::formatForDisplay(Auth::user()->credits) }}</div>
                    <div class="aurora-metric-card__sub">{{ __('Available balance') }}</div>
                </div>

                <div class="aurora-metric-card">
                    <div class="aurora-metric-card__head">
                        <div class="aurora-metric-card__label">{{ __('Monthly use') }}</div>
                        <span class="aurora-metric-card__icon aurora-metric-card__icon--indigo" aria-hidden="true"><i class="fas fa-chart-line"></i></span>
                    </div>
                    <div class="aurora-metric-card__value">{{ Currency::formatForDisplay($usage ?? 0) }}</div>
                    <div class="aurora-metric-card__sub">{{ $general_settings->credits_display_name }}</div>
                </div>

                <div class="aurora-metric-card">
                    <div class="aurora-metric-card__head">
                        <div class="aurora-metric-card__label">{{ __('Runway') }}</div>
                        <span class="aurora-metric-card__icon aurora-metric-card__icon--emerald" aria-hidden="true"><i class="fas fa-hourglass-half"></i></span>
                    </div>
                    @if ($credits > 10 && $usage > 0 && isset($timeLeft))
                        <div class="aurora-metric-card__value">{{ $timeLeft['value'] }} <span class="small font-weight-normal text-muted">{{ $timeLeft['unit'] }}</span></div>
                        <div class="aurora-metric-card__sub">{{ $timeLeft['message'] }}</div>
                    @else
                        <div class="aurora-metric-card__value">&mdash;</div>
                        <div class="aurora-metric-card__sub">{{ __('No active usage') }}</div>
                    @endif
                </div>
            </div>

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
