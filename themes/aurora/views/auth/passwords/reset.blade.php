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
                    <h2 class="h5 mb-1">{{ __('Choose a new password') }}</h2>
                    <p class="text-muted small mb-3">{{ __('Enter your email and a new password for your account.') }}</p>

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="form-group">
                            <div class="input-group">
                                <input type="email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="{{ __('Email') }}" required autocomplete="email">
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
                                <input id="resetPassword" type="password" class="form-control @error('password') is-invalid @enderror"
                                       placeholder="{{ __('Password') }}" name="password" required autocomplete="new-password">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-secondary" data-aurora-toggle-password="resetPassword" aria-label="Show password">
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
                                <input id="resetPasswordConfirm" type="password" class="form-control" name="password_confirmation"
                                       placeholder="{{ __('Retype password') }}" required autocomplete="new-password">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-secondary" data-aurora-toggle-password="resetPasswordConfirm" aria-label="Show password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">{{ __('Change password') }}</button>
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
