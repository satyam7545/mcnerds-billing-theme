@extends('layouts.app')

@section('content')
    @php($auroraSettings = \App\Support\AuroraTheme::get())
    <body class="hold-transition dark-mode login-page">
    <div class="aurora-auth-topbar">
        <button type="button" class="aurora-theme-toggle" data-aurora-theme-toggle aria-label="Toggle color mode">
            <i class="fas fa-sun"></i>
        </button>
    </div>

    <div class="aurora-auth-shell">
        <div class="login-box mx-auto">
            <div class="card card-outline card-primary">
                <div class="text-center card-header">
                    <a href="{{ route('welcome') }}" class="h4 d-inline-flex align-items-center text-decoration-none" style="gap: 10px;">
                        <img width="32" height="32" src="{{ $auroraSettings['resolved_logo'] }}" alt="{{ $auroraSettings['brand_name'] }}" class="rounded-circle">
                        <strong>{{ $auroraSettings['brand_name'] }}</strong>
                    </a>
                </div>
                <div class="card-body">
                    <h2 class="h5 mb-1">{{ __('Reset password') }}</h2>
                    <p class="text-muted small mb-3">{{ __('Enter your email address to receive a password reset link.') }}</p>

                    @if (session('status'))
                        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="form-group">
                            <div class="input-group">
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       placeholder="{{ __('Email') }}" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                <div class="input-group-append">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                </div>
                            </div>
                            @error('email')
                                <span class="text-danger small d-block mt-1" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        @php ($recaptchaVersion = app(App\Settings\GeneralSettings::class)->recaptcha_version)
                        @if ($recaptchaVersion)
                            <div class="mb-3">
                                @switch($recaptchaVersion)
                                    @case('v2')
                                        {!! htmlFormSnippet() !!}
                                        @break
                                    @case('v3')
                                        {!! RecaptchaV3::field('recaptchathree') !!}
                                        @break
                                    @case('turnstile')
                                        <x-turnstile-widget theme="dark" language="en-us" size="normal" />
                                        @error('cf-turnstile-response')
                                            <p class="text-danger small mt-1">{{ $message }}</p>
                                        @enderror
                                        @break
                                @endswitch
                                @error('g-recaptcha-response')
                                    <span class="text-danger small d-block mt-1" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        @endif

                        <button type="submit" class="btn btn-primary btn-block">{{ __('Request new password') }}</button>
                    </form>

                    <div class="text-center mt-3 pt-3 border-top" style="border-color: var(--aurora-border) !important;">
                        <a href="{{ route('login') }}" class="small">{{ __('Back to sign in') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </body>
@endsection
