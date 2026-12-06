<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @php($website_settings = app(App\Settings\WebsiteSettings::class))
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

    <link rel="preload" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}" as="style"
          onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    </noscript>
    <script src="{{ asset('js/app.js') }}"></script>

    @vite('themes/default/sass/app.scss')
    <link rel="stylesheet" href="{{ asset('themes/aurora/css/aurora-theme.css') }}">
    <script src="{{ asset('themes/aurora/js/aurora.js') }}" defer></script>
</head>

<body class="hold-transition dark-mode">
    <div class="aurora-auth-shell">
        <div class="card card-outline card-primary" style="width: min(520px, 100%);">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span class="badge badge-danger tabular-nums">{{ __('ERROR') }} {{ $errorCode }} &middot; {{ $title }}</span>
                <button type="button" class="aurora-theme-toggle" data-aurora-theme-toggle aria-label="Toggle color mode">
                    <i class="fas fa-sun"></i>
                </button>
            </div>
            <div class="card-body">
                <h1 class="h4 mb-2">{{ $title }}</h1>
                <p class="text-muted mb-3">{{ $message }}</p>

                @if (($exception ?? false) && Auth::check() && Auth::user()->can('errors.view'))
                    <div class="alert alert-secondary small mb-3">
                        <strong>{{ $exception->getMessage() }}</strong>
                    </div>
                @endif

                @if ($homeLink ?? false)
                    <a href="{{ route('home') }}" class="btn btn-primary">
                        <i class="fas fa-home mr-2"></i>{{ __('Go home') }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</body>

</html>
