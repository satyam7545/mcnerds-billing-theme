@extends('layouts.main')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="mb-2 row align-items-center">
                <div class="col-sm-6">
                    <h1>{{ __('Servers') }} <span class="small text-muted tabular-nums ml-2">{{ Auth::user()->Servers->count() }} / {{ Auth::user()->server_limit }}</span></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Dashboard') }}</a></li>
                        <li class="breadcrumb-item active">{{ __('Servers') }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="mb-4 d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a @if (Auth::user()->Servers->count() >= Auth::user()->server_limit) disabled="disabled" title="Server limit reached!" @endif
                       @cannot('user.server.create') disabled="disabled" title="No Permission!" @endcannot
                       href="{{ route('servers.create') }}"
                       class="btn btn-primary @if (Auth::user()->Servers->count() >= Auth::user()->server_limit) disabled @endif @cannot('user.server.create') disabled @endcannot">
                        <i class="mr-2 fa fa-plus"></i>{{ __('Create Server') }}
                    </a>
                    @if (Auth::user()->Servers->count() > 0 && !empty($phpmyadmin_url))
                        <a href="{{ $phpmyadmin_url }}" target="_blank" rel="noopener" class="btn btn-secondary">
                            <i class="mr-2 fas fa-database"></i>{{ __('Database') }}
                        </a>
                    @endif
                </div>
            </div>

            @if ($servers->count() === 0)
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-server fa-2x text-muted mb-3"></i>
                        <h4 class="h5">{{ __('No servers yet') }}</h4>
                        <p class="text-muted mb-3">{{ __('Create your first server to see status, plan limits, and quick controls here.') }}</p>
                        @can('user.server.create')
                            @if (Auth::user()->Servers->count() < Auth::user()->server_limit)
                                <a href="{{ route('servers.create') }}" class="btn btn-primary">
                                    <i class="mr-2 fa fa-plus"></i>{{ __('Create Server') }}
                                </a>
                            @endif
                        @endcan
                    </div>
                </div>
            @else
                <div class="aurora-servers-grid">
                    @foreach ($servers as $server)
                        @if ($server->location && $server->node && $server->nest && $server->egg)
                            <div class="card aurora-server-card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h3 class="card-title mb-0 text-truncate">{{ $server->name }}</h3>
                                    @if ($server->suspended)
                                        <span class="badge badge-danger">{{ __('Suspended') }}</span>
                                    @elseif ($server->canceled)
                                        <span class="badge badge-warning">{{ __('Canceled') }}</span>
                                    @else
                                        <span class="badge badge-success">{{ __('Active') }}</span>
                                    @endif
                                </div>
                                <div class="card-body">
                                    <div class="aurora-server-meta">
                                        <div>
                                            <div class="aurora-server-meta__label">{{ __('Location') }}</div>
                                            <div class="aurora-server-meta__value">{{ $server->location }}</div>
                                        </div>
                                        <div>
                                            <div class="aurora-server-meta__label">{{ __('Node') }}</div>
                                            <div class="aurora-server-meta__value">{{ $server->node }}</div>
                                        </div>
                                        <div>
                                            <div class="aurora-server-meta__label">{{ __('Software') }}</div>
                                            <div class="aurora-server-meta__value">{{ $server->nest }}</div>
                                        </div>
                                        <div>
                                            <div class="aurora-server-meta__label">{{ __('Specification') }}</div>
                                            <div class="aurora-server-meta__value">{{ $server->egg }}</div>
                                        </div>
                                        <div>
                                            <div class="aurora-server-meta__label">{{ __('Plan') }}</div>
                                            <div class="aurora-server-meta__value">
                                                {{ $server->product->name }}
                                                <i data-toggle="popover" data-trigger="hover" data-html="true"
                                                   data-content="{{ __('CPU') }}: {{ $server->product->cpu == 0 ? 'Unlimited' : ($server->product->cpu / 100) }} {{ __('vCores') }} <br/>{{ __('RAM') }}: {{ $server->product->memory == 0 ? 'Unlimited' : $server->product->memory }} MB <br/>{{ __('Disk') }}: {{ $server->product->disk == 0 ? 'Unlimited' : $server->product->disk }} MB"
                                                   class="fas fa-info-circle text-muted ml-1"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="aurora-server-meta__label">{{ __('Price') }}</div>
                                            <div class="aurora-server-meta__value tabular-nums">{{ $server->product->display_price }} {{ $credits_display_name }}</div>
                                        </div>
                                    </div>

                                    <div class="small text-muted tabular-nums">
                                        {{ __('Next Billing Cycle') }}:
                                        @if ($server->suspended)
                                            &mdash;
                                        @else
                                            @switch($server->product->billing_period)
                                                @case('monthly') {{ \Carbon\Carbon::parse($server->last_billed)->addMonth()->toDayDateTimeString() }} @break
                                                @case('weekly') {{ \Carbon\Carbon::parse($server->last_billed)->addWeek()->toDayDateTimeString() }} @break
                                                @case('daily') {{ \Carbon\Carbon::parse($server->last_billed)->addDay()->toDayDateTimeString() }} @break
                                                @case('hourly') {{ \Carbon\Carbon::parse($server->last_billed)->addHour()->toDayDateTimeString() }} @break
                                                @case('quarterly') {{ \Carbon\Carbon::parse($server->last_billed)->addMonths(3)->toDayDateTimeString() }} @break
                                                @case('half-annually') {{ \Carbon\Carbon::parse($server->last_billed)->addMonths(6)->toDayDateTimeString() }} @break
                                                @case('annually') {{ \Carbon\Carbon::parse($server->last_billed)->addYear()->toDayDateTimeString() }} @break
                                                @default {{ __('Unknown') }}
                                            @endswitch
                                        @endif
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="aurora-server-actions">
                                        <a href="{{ $pterodactyl_url }}/server/{{ $server->identifier }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">
                                            <i class="fas fa-external-link-alt mr-1"></i>{{ __('Manage') }}
                                        </a>
                                        <a href="{{ route('servers.show', ['server' => $server->id]) }}" class="btn btn-secondary btn-sm">
                                            <i class="fas fa-cog mr-1"></i>{{ __('Settings') }}
                                        </a>
                                        <button type="button" onclick="handleServerCancel('{{ $server->id }}');"
                                                class="btn btn-outline-warning btn-sm" {{ $server->suspended || $server->canceled ? 'disabled' : '' }}>
                                            <i class="fas fa-ban mr-1"></i>{{ __('Cancel') }}
                                        </button>
                                        <button type="button" onclick="handleServerDelete('{{ $server->id }}');"
                                                class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-trash mr-1"></i>{{ __('Delete') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <script>
        const handleServerCancel = (serverId) => {
            Swal.fire({
                title: "{{ __('Cancel Server?') }}",
                text: "{{ __('This will cancel your current server to the next billing period. It will get suspended when the current period runs out.') }}",
                icon: 'warning',
                confirmButtonColor: '#d9534f',
                showCancelButton: true,
                confirmButtonText: "{{ __('Yes, cancel it!') }}",
                cancelButtonText: "{{ __('No, abort!') }}",
                reverseButtons: true
            }).then((result) => {
                if (result.value) {
                    fetch("{{ route('servers.cancel', '') }}" + '/' + serverId, {
                        method: 'PATCH',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                    }).then(() => window.location.reload())
                      .catch(() => Swal.fire({ title: "{{ __('Error') }}", text: "{{ __('Something went wrong, please try again later.') }}", icon: 'error' }));
                }
            });
        };

        const handleServerDelete = (serverId) => {
            Swal.fire({
                title: "{{ __('Delete Server?') }}",
                html: "{!! __('This is an irreversible action, all files of this server will be removed. <strong>No funds will get refunded</strong>.') !!}",
                icon: 'warning',
                confirmButtonColor: '#d9534f',
                showCancelButton: true,
                confirmButtonText: "{{ __('Yes, delete it!') }}",
                cancelButtonText: "{{ __('No, abort!') }}",
                reverseButtons: true
            }).then((result) => {
                if (result.value) {
                    fetch("{{ route('servers.destroy', '') }}" + '/' + serverId, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                    }).then(() => window.location.reload())
                      .catch(() => Swal.fire({ title: "{{ __('Error') }}", text: "{{ __('Something went wrong, please try again later.') }}", icon: 'error' }));
                }
            });
        };
    </script>
@endsection
