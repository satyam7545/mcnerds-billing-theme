@extends('layouts.app')

@section('content')
    @php($website_settings = app(App\Settings\WebsiteSettings::class))
    @php($auroraSettings = \App\Support\AuroraTheme::get())
    @php($authLayout = in_array($auroraSettings['auth_layout'] ?? 'split', ['split', 'centered', 'background'], true) ? $auroraSettings['auth_layout'] : 'split')

    <body class="hold-transition dark-mode register-page">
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
                        <li><i class="fas fa-bolt"></i><span>{{ __('Create an account and deploy your first server in minutes.') }}</span></li>
                        <li><i class="fas fa-shield-alt"></i><span>{{ __('Manage billing, quotas, and support tickets in one place.') }}</span></li>
                    </ul>
                </div>
            @endif

            <div class="register-box mx-auto">
                <div class="card card-outline card-primary">
                    <div class="text-center card-header">
                        <a href="{{ route('welcome') }}" class="h4 d-inline-flex align-items-center text-decoration-none" style="gap: 10px;">
                            <img width="32" height="32" src="{{ $auroraSettings['resolved_logo'] }}" alt="{{ $auroraSettings['brand_name'] }}" class="rounded-circle">
                            <strong>{{ $auroraSettings['brand_name'] }}</strong>
                        </a>
                    </div>
                    <div class="card-body">
                        @if (!app(App\Settings\UserSettings::class)->creation_enabled)
                            <div class="alert alert-warning">
                                <h5><i class="icon fas fa-exclamation-circle mr-1"></i> {{ __('Registration closed') }}</h5>
                                {{ __('The administrator has disabled new account registration.') }}
                            </div>
                            <a class="btn btn-primary btn-block" href="{{ route('login') }}">{{ __('Back to sign in') }}</a>
                        @else
                            <h2 class="h5 mb-1">{{ __('Create account') }}</h2>
                            <p class="text-muted small mb-3">{{ __('Register a new account to get started.') }}</p>

                            <form method="POST" action="{{ route('register') }}">
                                @csrf
                                @error('ip')
                                    <div class="alert alert-danger py-2 small">{{ $message }}</div>
                                @enderror
                                @error('registered')
                                    <div class="alert alert-danger py-2 small">{{ $message }}</div>
                                @enderror
                                @if ($errors->has('ptero_registration_error'))
                                    @foreach ($errors->get('ptero_registration_error') as $err)
                                        <div class="alert alert-danger py-2 small">{{ $err }}</div>
                                    @endforeach
                                @endif

                                <div class="form-group">
                                    <div class="input-group">
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                               name="name" value="{{ old('name') }}" placeholder="{{ __('Username') }}"
                                               required autocomplete="name" autofocus>
                                        <div class="input-group-append">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        </div>
                                    </div>
                                    @error('name')
                                        <span class="text-danger small d-block mt-1" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <div class="input-group">
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                               placeholder="{{ __('Email') }}" value="{{ old('email') }}" required autocomplete="email">
                                        <div class="input-group-append">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        </div>
                                    </div>
                                    @error('email')
                                        <span class="text-danger small d-block mt-1" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <div class="input-group">
                                        <input id="regPassword" type="password" class="form-control @error('password') is-invalid @enderror"
                                               placeholder="{{ __('Password') }}" name="password" required autocomplete="new-password">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-secondary" data-aurora-toggle-password="regPassword" aria-label="Show password">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    @error('password')
                                        <span class="text-danger small d-block mt-1" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <div class="input-group">
                                        <input id="regPasswordConfirm" type="password" class="form-control" name="password_confirmation"
                                               placeholder="{{ __('Retype password') }}" required autocomplete="new-password">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-secondary" data-aurora-toggle-password="regPasswordConfirm" aria-label="Show password">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                @if (app(App\Settings\ReferralSettings::class)->enabled)
                                    <div class="form-group">
                                        <div class="input-group">
                                            <input type="text" value="{{ Request::get('ref') }}" class="form-control"
                                                   name="referral_code" placeholder="{{ __('Referral code') }} ({{ __('optional') }})">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><i class="fas fa-user-check"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                @endif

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

                                @if ($website_settings->show_tos)
                                    <div class="icheck-primary mb-3">
                                        <input type="checkbox" id="agreeTerms" name="terms" value="agree">
                                        <label for="agreeTerms" class="small mb-0">
                                            {{ __('I agree to the') }}
                                            <a target="_blank" href="{{ route('terms', 'tos') }}">{{ __('Terms of Service') }}</a>
                                        </label>
                                    </div>
                                    @error('terms')
                                        <span class="text-danger small d-block mb-2" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                @endif

                                <button type="submit" class="btn btn-primary btn-block">{{ __('Register') }}</button>
                            </form>

                            <div class="text-center mt-3 pt-3 border-top" style="border-color: var(--aurora-border) !important;">
                                <a href="{{ route('login') }}" class="small">{{ __('I already have an account') }}</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    </body>
@endsection
