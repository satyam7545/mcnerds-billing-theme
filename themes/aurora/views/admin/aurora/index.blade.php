@extends('layouts.main')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="mb-2 row align-items-center">
                <div class="col-sm-6">
                    <h1>{{ __('McNerds Aurora Appearance') }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.overview.index') }}">{{ __('Admin') }}</a></li>
                        <li class="breadcrumb-item active">{{ __('Aurora Appearance') }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>{{ __('Could not save appearance settings:') }}</strong>
                    <ul class="mb-0 mt-1 pl-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="aurora-admin-banner">
                <div>
                    <h4 class="mb-1">{{ __('Appearance Customizer') }}</h4>
                    <p class="mb-0 text-muted">{{ __('Change layout, palette tokens, branding, and sign-in presentation without rebuilding assets.') }}</p>
                </div>
                <div class="d-flex flex-wrap" style="gap: 8px;">
                    <a href="{{ route('admin.aurora.export') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-download mr-1"></i>{{ __('Export JSON') }}
                    </a>
                    <form action="{{ route('admin.aurora.reset') }}" method="POST" onsubmit="return confirm('Reset McNerds Aurora appearance to defaults?');">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-undo mr-1"></i>{{ __('Reset to defaults') }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="aurora-customizer-grid">
                <div>
                    <form id="auroraCustomizerForm" action="{{ route('admin.aurora.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <ul class="nav nav-tabs mb-3" id="auroraTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#tabBrand" role="tab">{{ __('Brand & Layout') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tabColors" role="tab">{{ __('Colors & Effects') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tabMedia" role="tab">{{ __('Media') }}</a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="tabBrand" role="tabpanel">
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 form-group">
                                                <label for="brand_name">{{ __('Brand Name') }}</label>
                                                <input id="brand_name" type="text" name="brand_name" class="form-control"
                                                       value="{{ old('brand_name', $settings['brand_name']) }}" required maxlength="64">
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label for="default_mode">{{ __('Default Color Mode') }}</label>
                                                <select id="default_mode" name="default_mode" class="form-control">
                                                    <option value="dark" {{ old('default_mode', $settings['default_mode']) === 'dark' ? 'selected' : '' }}>{{ __('Dark (McNerds Aurora)') }}</option>
                                                    <option value="light" {{ old('default_mode', $settings['default_mode']) === 'light' ? 'selected' : '' }}>{{ __('Light') }}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 form-group">
                                                <label for="layout_mode">{{ __('Desktop Navigation Layout') }}</label>
                                                <select id="layout_mode" name="layout_mode" class="form-control">
                                                    <option value="sidebar" {{ old('layout_mode', $settings['layout_mode']) === 'sidebar' ? 'selected' : '' }}>{{ __('Sidebar') }}</option>
                                                    <option value="topnav" {{ old('layout_mode', $settings['layout_mode']) === 'topnav' ? 'selected' : '' }}>{{ __('Top Navigation') }}</option>
                                                    <option value="dock" {{ old('layout_mode', $settings['layout_mode']) === 'dock' ? 'selected' : '' }}>{{ __('Compact Dock') }}</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label for="auth_layout">{{ __('Sign-in Page Layout') }}</label>
                                                <select id="auth_layout" name="auth_layout" class="form-control">
                                                    <option value="split" {{ old('auth_layout', $settings['auth_layout']) === 'split' ? 'selected' : '' }}>{{ __('Split Hero + Form') }}</option>
                                                    <option value="centered" {{ old('auth_layout', $settings['auth_layout']) === 'centered' ? 'selected' : '' }}>{{ __('Centered Card') }}</option>
                                                    <option value="background" {{ old('auth_layout', $settings['auth_layout']) === 'background' ? 'selected' : '' }}>{{ __('Full Art Background') }}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="auth_headline">{{ __('Sign-in Headline') }}</label>
                                            <input id="auth_headline" type="text" name="auth_headline" class="form-control"
                                                   value="{{ old('auth_headline', $settings['auth_headline']) }}" required maxlength="140">
                                        </div>

                                        <div class="form-group">
                                            <label for="auth_subtitle">{{ __('Sign-in Subtitle') }}</label>
                                            <input id="auth_subtitle" type="text" name="auth_subtitle" class="form-control"
                                                   value="{{ old('auth_subtitle', $settings['auth_subtitle']) }}" required maxlength="240">
                                        </div>

                                        <div class="form-group mb-0">
                                            <label for="footer_text">{{ __('Custom Footer Text (optional)') }}</label>
                                            <input id="footer_text" type="text" name="footer_text" class="form-control"
                                                   placeholder="{{ __('Leave empty to use default copyright') }}"
                                                   value="{{ old('footer_text', $settings['footer_text']) }}" maxlength="200">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="tabColors" role="tabpanel">
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4 form-group">
                                                <label for="primary_start">{{ __('Primary Gradient Start') }}</label>
                                                <div class="aurora-swatch-row">
                                                    <input id="primary_start" type="color" name="primary_start" value="{{ old('primary_start', $settings['primary_start']) }}">
                                                    <span class="small text-muted tabular-nums">{{ old('primary_start', $settings['primary_start']) }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 form-group">
                                                <label for="primary_end">{{ __('Primary Gradient End') }}</label>
                                                <div class="aurora-swatch-row">
                                                    <input id="primary_end" type="color" name="primary_end" value="{{ old('primary_end', $settings['primary_end']) }}">
                                                    <span class="small text-muted tabular-nums">{{ old('primary_end', $settings['primary_end']) }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 form-group">
                                                <label for="accent_color">{{ __('Accent / Focus Ring') }}</label>
                                                <div class="aurora-swatch-row">
                                                    <input id="accent_color" type="color" name="accent_color" value="{{ old('accent_color', $settings['accent_color']) }}">
                                                    <span class="small text-muted tabular-nums">{{ old('accent_color', $settings['accent_color']) }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 form-group">
                                                <label for="glass_blur">{{ __('Glass Backdrop Blur (px)') }}</label>
                                                <input id="glass_blur" type="number" name="glass_blur" min="0" max="40" class="form-control tabular-nums"
                                                       value="{{ old('glass_blur', $settings['glass_blur']) }}">
                                            </div>
                                            <div class="col-md-6 form-group d-flex align-items-end">
                                                <div class="custom-control custom-switch mb-2">
                                                    <input type="hidden" name="enable_command_palette" value="0">
                                                    <input type="checkbox" class="custom-control-input" id="enable_command_palette"
                                                           name="enable_command_palette" value="1"
                                                           {{ old('enable_command_palette', $settings['enable_command_palette']) ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="enable_command_palette">{{ __('Enable Command Palette (Ctrl + K)') }}</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group mb-0">
                                            <label for="custom_css">{{ __('Custom CSS (optional)') }}</label>
                                            <textarea id="custom_css" name="custom_css" rows="4" class="form-control"
                                                      placeholder="/* Optional CSS overrides */">{{ old('custom_css', $settings['custom_css']) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="tabMedia" role="tabpanel">
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="logo_url">{{ __('Logo URL or Upload') }}</label>
                                            <input id="logo_url" type="text" name="logo_url" class="form-control mb-2"
                                                   placeholder="https://..." value="{{ old('logo_url', $settings['logo_url']) }}">
                                            <input type="file" name="logo_file" class="form-control-file" accept="image/*">
                                        </div>

                                        <div class="form-group">
                                            <label for="favicon_url">{{ __('Favicon URL or Upload') }}</label>
                                            <input id="favicon_url" type="text" name="favicon_url" class="form-control mb-2"
                                                   placeholder="https://..." value="{{ old('favicon_url', $settings['favicon_url']) }}">
                                            <input type="file" name="favicon_file" class="form-control-file" accept=".ico,.png,.svg">
                                        </div>

                                        <div class="form-group mb-0">
                                            <label for="auth_background_url">{{ __('Sign-in Background URL or Upload') }}</label>
                                            <input id="auth_background_url" type="text" name="auth_background_url" class="form-control mb-2"
                                                   placeholder="https://..." value="{{ old('auth_background_url', $settings['auth_background_url']) }}">
                                            <input type="file" name="auth_bg_file" class="form-control-file" accept="image/*">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mb-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i>{{ __('Save changes') }}
                            </button>
                        </div>
                    </form>

                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-file-import mr-2"></i>{{ __('Import Settings JSON') }}</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.aurora.import') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                                @csrf
                                <input type="file" name="settings_file" accept=".json,application/json" required class="form-control-file" style="max-width: 280px;">
                                <button type="submit" class="btn btn-secondary btn-sm">{{ __('Import JSON') }}</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="card aurora-preview-card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-eye mr-2"></i>{{ __('Live Preview') }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="aurora-preview-stage">
                            <div id="auroraPreviewCard" class="aurora-preview-glass" style="border-top: 2px solid {{ $settings['accent_color'] }};">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <strong id="auroraPreviewBrand">{{ $settings['brand_name'] }}</strong>
                                    <span class="aurora-credits-pill tabular-nums">
                                        <i class="fas fa-coins text-info"></i> 1,250.00
                                    </span>
                                </div>
                                <p class="text-muted small mb-3">
                                    {{ __('Glass card preview with live gradient and accent ring.') }}
                                </p>
                                <button id="auroraPreviewBtn" type="button" class="btn btn-primary btn-sm btn-block">
                                    {{ __('Save changes') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
