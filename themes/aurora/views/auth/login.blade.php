@extends('layouts.app')

@section('content')
    @php($website_settings = app(App\Settings\WebsiteSettings::class))
    @php($auroraSettings = \App\Support\AuroraTheme::get())
    @php($authLayout = in_array($auroraSettings['auth_layout'] ?? 'split', ['split', 'centered', 'background'], true) ? $auroraSettings['auth_layout'] : 'split')

    <body class="hold-transition dark-mode login-page">
    <div class="aurora-auth-topbar">
        <button type="button" class="aurora-theme-toggle" data-aurora-theme-toggle aria-label="Toggle color mode">
            <i class="fas fa-sun"></i>
        </button>
    </div>

    <div class="aurora-auth-shell">
        <div class="{{ $authLayout === 'split' ? 'aurora-auth-split' : '' }}">
            @if ($authLayout === 'split')
                <div class="aurora-auth-hero">
                    <a href="{{ route('welcome') }}" class="d-inline-flex align-items-center mb-4 text-decoration-none" style="gap: 10px;">
                        <img width="36" height="36" src="{{ $auroraSettings['resolved_icon'] }}" alt="{{ $auroraSettings['brand_name'] }}" class="rounded-circle">
                        <strong style="font-size: 1.15rem; color: var(--aurora-text);">{{ $auroraSettings['brand_name'] }}</strong>
                    </a>
                    <h1>{{ $auroraSettings['auth_headline'] }}</h1>
                    <p class="text-muted mb-0" style="max-width: 44ch;">{{ $auroraSettings['auth_subtitle'] }}</p>
                    <ul class="aurora-auth-hero__list">
                        <li><i class="fas fa-coins"></i><span>{{ __('Check your credit balance and billing cycle at a glance.') }}</span></li>
                        <li><i class="fas fa-server"></i><span>{{ __('Launch, manage, and resize servers from one panel.') }}</span></li>
                        <li><i class="fas fa-life-ring"></i><span>{{ __('Reach support tickets without leaving your account.') }}</span></li>
                    </ul>

                    @if ($website_settings->show_imprint || $website_settings->show_privacy || $website_settings->show_tos)
                        <div class="mt-4 small text-muted">
                            @if ($website_settings->show_imprint)
                                <a target="_blank" href="{{ route('terms', 'imprint') }}">{{ __('Imprint') }}</a>
                            @endif
                            @if ($website_settings->show_imprint && ($website_settings->show_privacy || $website_settings->show_tos)) · @endif
                            @if ($website_settings->show_privacy)
                                <a target="_blank" href="{{ route('terms', 'privacy') }}">{{ __('Privacy') }}</a>
                            @endif
                            @if ($website_settings->show_privacy && $website_settings->show_tos) · @endif
                            @if ($website_settings->show_tos)
                                <a target="_blank" href="{{ route('terms', 'tos') }}">{{ __('Terms of Service') }}</a>
                            @endif
                        </div>
                    @endif
                </div>
            @endif

            <div class="login-box mx-auto">
                <div class="card card-outline card-primary">
                    <div class="text-center card-header">
                        <a href="{{ route('welcome') }}" class="h4 d-inline-flex align-items-center text-decoration-none" style="gap: 10px;">
                            @if ($website_settings->enable_login_logo || $authLayout !== 'split')
                                <img width="32" height="32" src="{{ $auroraSettings['resolved_logo'] }}" alt="{{ $auroraSettings['brand_name'] }}" class="rounded-circle">
                            @endif
                            <strong>{{ $auroraSettings['brand_name'] }}</strong>
                        </a>
                    </div>
                    <div class="card-body">
                        <h2 class="h5 mb-1">{{ __('Sign in') }}</h2>
                        <p class="text-muted small mb-3">{{ __('Sign in to manage your servers and balance.') }}</p>

                        @if (session('message'))
                            <div class="alert alert-danger">{{ session('message') }}</div>
                        @endif
                        @if (Session::has('error'))
                            <div class="alert alert-danger">{{ Session::get('error') }}</div>
                        @endif

                        <form action="{{ route('login') }}" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="loginEmail" class="small text-muted">{{ __('Email or Username') }}</label>
                                <div class="input-group">
                                    <input id="loginEmail" type="text" name="email" value="{{ old('email') }}"
                                           class="form-control @error('email') is-invalid @enderror @error('name') is-invalid @enderror"
                                           placeholder="{{ __('you@example.com') }}" required autofocus>
                                    <div class="input-group-append">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    </div>
                                </div>
                                @if ($errors->get('email') || $errors->get('name'))
                                    <span class="text-danger small d-block mt-1" role="alert">
                                        <strong>{{ $errors->first('email') ?: $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="form-group">
                                <label for="loginPassword" class="small text-muted">{{ __('Password') }}</label>
                                <div class="input-group">
                                    <input id="loginPassword" type="password" name="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="{{ __('Password') }}" required>
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-secondary" data-aurora-toggle-password="loginPassword" aria-label="Show password">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                @error('password')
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

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="icheck-primary">
                                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label for="remember" class="mb-0 small">{{ __('Remember Me') }}</label>
                                </div>
                                @if (Route::has('password.request'))
                                    <a class="small" href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a>
                                @endif
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">{{ __('Sign In') }}</button>
                        </form>

                        <div class="text-center mt-3 pt-3 border-top" style="border-color: var(--aurora-border) !important;">
                            <span class="small text-muted">{{ __('New here?') }}</span>
                            <a href="{{ route('register') }}" class="small ml-1">{{ __('Create an account') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </body>
@endsection
