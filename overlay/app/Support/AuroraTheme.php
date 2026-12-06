<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class AuroraTheme
{
    public static function defaults(): array
    {
        return [
            'brand_name' => config('app.name', 'McNerds'),
            'default_mode' => 'dark',
            'layout_mode' => 'sidebar',
            'auth_layout' => 'split',
            'auth_headline' => 'Manage your servers and balance in one place.',
            'auth_subtitle' => 'Deploy game servers, track credit usage, and reach support without switching tabs.',
            'footer_text' => '',
            'primary_start' => '#7C3AED',
            'primary_end' => '#6366F1',
            'accent_color' => '#22D3EE',
            'glass_blur' => 18,
            'enable_command_palette' => true,
            'logo_url' => '',
            'favicon_url' => '',
            'auth_background_url' => '',
            'custom_css' => '',
        ];
    }

    public static function sanitizeHex(?string $value, string $fallback): string
    {
        $value = is_string($value) ? trim($value) : '';

        return preg_match('/^#[0-9A-Fa-f]{6}$/', $value) === 1 ? strtoupper($value) : $fallback;
    }

    public static function safeUrl(?string $url): string
    {
        $url = is_string($url) ? trim($url) : '';
        if ($url === '' || preg_match('/[\x00-\x1F\x7F"\'<>()\\\\]/', $url) === 1) {
            return '';
        }

        if (str_starts_with($url, '/') && !str_starts_with($url, '//')) {
            return $url;
        }

        if (filter_var($url, FILTER_VALIDATE_URL) !== false) {
            $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
            if (in_array($scheme, ['http', 'https'], true)) {
                return $url;
            }
        }

        return '';
    }

    public static function sanitizeCss(?string $css): string
    {
        if (!is_string($css) || $css === '') {
            return '';
        }

        $clean = str_replace("\0", '', $css);
        $clean = preg_replace('/<\s*\/?\s*style\b[^>]*>/i', '', $clean) ?? '';
        $clean = preg_replace('/@import\b[^;]*;?/i', '', $clean) ?? '';
        $clean = preg_replace('/expression\s*\(/i', '', $clean) ?? '';

        return substr(trim($clean), 0, 12000);
    }

    public static function get(): array
    {
        $defaults = self::defaults();
        $settings = $defaults;
        $path = storage_path('app/aurora-theme.json');

        if (File::exists($path)) {
            $decoded = json_decode(File::get($path), true);
            if (is_array($decoded)) {
                foreach (array_intersect_key($decoded, $defaults) as $key => $value) {
                    if ($value !== null && $value !== '') {
                        $settings[$key] = $value;
                    }
                }
            }
        }

        $settings['brand_name'] = is_string($settings['brand_name']) ? substr(trim($settings['brand_name']), 0, 64) : $defaults['brand_name'];
        $settings['default_mode'] = in_array($settings['default_mode'] ?? 'dark', ['dark', 'light'], true) ? $settings['default_mode'] : 'dark';
        $settings['layout_mode'] = in_array($settings['layout_mode'] ?? 'sidebar', ['sidebar', 'topnav', 'dock'], true) ? $settings['layout_mode'] : 'sidebar';
        $settings['auth_layout'] = in_array($settings['auth_layout'] ?? 'split', ['split', 'centered', 'background'], true) ? $settings['auth_layout'] : 'split';
        $settings['auth_headline'] = is_string($settings['auth_headline']) ? substr(trim($settings['auth_headline']), 0, 140) : $defaults['auth_headline'];
        $settings['auth_subtitle'] = is_string($settings['auth_subtitle']) ? substr(trim($settings['auth_subtitle']), 0, 240) : $defaults['auth_subtitle'];
        $settings['footer_text'] = is_string($settings['footer_text']) ? substr(trim($settings['footer_text']), 0, 200) : '';
        $settings['primary_start'] = self::sanitizeHex(is_string($settings['primary_start']) ? $settings['primary_start'] : null, $defaults['primary_start']);
        $settings['primary_end'] = self::sanitizeHex(is_string($settings['primary_end']) ? $settings['primary_end'] : null, $defaults['primary_end']);
        $settings['accent_color'] = self::sanitizeHex(is_string($settings['accent_color']) ? $settings['accent_color'] : null, $defaults['accent_color']);
        $settings['glass_blur'] = max(0, min(40, (int) ($settings['glass_blur'] ?? 18)));
        $settings['enable_command_palette'] = (bool) ($settings['enable_command_palette'] ?? true);
        $settings['logo_url'] = self::safeUrl(is_string($settings['logo_url']) ? $settings['logo_url'] : '');
        $settings['favicon_url'] = self::safeUrl(is_string($settings['favicon_url']) ? $settings['favicon_url'] : '');
        $settings['auth_background_url'] = self::safeUrl(is_string($settings['auth_background_url']) ? $settings['auth_background_url'] : '');
        $settings['custom_css'] = self::sanitizeCss(is_string($settings['custom_css']) ? $settings['custom_css'] : '');

        $settings['resolved_logo'] = $settings['logo_url'] !== ''
            ? $settings['logo_url']
            : (Storage::disk('public')->exists('logo.png') ? asset('storage/logo.png') : asset('images/ctrlpanel_logo.png'));

        $settings['resolved_icon'] = $settings['logo_url'] !== ''
            ? $settings['logo_url']
            : (Storage::disk('public')->exists('icon.png') ? asset('storage/icon.png') : asset('images/ctrlpanel_logo.png'));

        $settings['resolved_favicon'] = $settings['favicon_url'] !== ''
            ? $settings['favicon_url']
            : (Storage::disk('public')->exists('favicon.ico') ? asset('storage/favicon.ico') : asset('favicon.ico'));

        $settings['resolved_layout'] = $settings['layout_mode'];

        return $settings;
    }

    public static function cmdkItems($generalSettings, bool $ticketEnabled): array
    {
        $user = auth()->user();
        $items = [
            ['label' => __('Dashboard'), 'group' => __('Workspace'), 'url' => route('home'), 'icon' => 'fas fa-home'],
            ['label' => __('Servers'), 'group' => __('Workspace'), 'url' => route('servers.index'), 'icon' => 'fas fa-server'],
            ['label' => __('Create Server'), 'group' => __('Workspace'), 'url' => route('servers.create'), 'icon' => 'fas fa-plus'],
            ['label' => __('Profile'), 'group' => __('Account'), 'url' => route('profile.index'), 'icon' => 'fas fa-user'],
            ['label' => __('Preferences'), 'group' => __('Account'), 'url' => route('preferences.index'), 'icon' => 'fas fa-cog'],
            ['label' => __('Notifications'), 'group' => __('Account'), 'url' => route('notifications.index'), 'icon' => 'fas fa-bell'],
            ['label' => __('Toggle light / dark mode'), 'group' => __('Action'), 'action' => 'toggle-theme', 'icon' => 'fas fa-adjust'],
            ['label' => __('Redeem voucher code'), 'group' => __('Action'), 'action' => 'redeem-voucher', 'icon' => 'fas fa-money-check-alt'],
        ];

        if (config('app.env') == 'local' || $generalSettings->store_enabled) {
            $items[] = ['label' => __('Store'), 'group' => __('Workspace'), 'url' => route('store.index'), 'icon' => 'fas fa-coins'];
        }
        if ($ticketEnabled && $user && $user->canAny(\App\Constants\PermissionGroups::TICKET_PERMISSIONS)) {
            $items[] = ['label' => __('Support Tickets'), 'group' => __('Workspace'), 'url' => route('ticket.index'), 'icon' => 'fas fa-ticket-alt'];
        }
        if ($user && $user->canAny(\App\Constants\PermissionGroups::OVERVIEW_PERMISSIONS)) {
            $items[] = ['label' => __('Admin Overview'), 'group' => __('Admin'), 'url' => route('admin.overview.index'), 'icon' => 'fas fa-shield-alt'];
        }
        if ($user && $user->canAny(\App\Constants\PermissionGroups::SETTINGS_PERMISSIONS) && \Illuminate\Support\Facades\Route::has('admin.aurora.index')) {
            $items[] = ['label' => __('Aurora Appearance'), 'group' => __('Admin'), 'url' => route('admin.aurora.index'), 'icon' => 'fas fa-palette'];
        }

        return $items;
    }

    public static function homeServers($user, int $limit = 3)
    {
        if (!$user) {
            return collect();
        }

        return $user->servers()->with('product')->latest()->take($limit)->get();
    }
}
