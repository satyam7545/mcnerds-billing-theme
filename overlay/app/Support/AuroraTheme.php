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

    public static function get(): array
    {
        $settings = self::defaults();
        $path = storage_path('app/aurora-theme.json');

        if (File::exists($path)) {
            $decoded = json_decode(File::get($path), true);
            if (is_array($decoded)) {
                foreach ($decoded as $key => $value) {
                    if ($value !== null && $value !== '') {
                        $settings[$key] = $value;
                    }
                }
            }
        }

        $settings['resolved_logo'] = $settings['logo_url'] !== ''
            ? $settings['logo_url']
            : (Storage::disk('public')->exists('logo.png') ? asset('storage/logo.png') : asset('images/ctrlpanel_logo.png'));

        $settings['resolved_icon'] = $settings['logo_url'] !== ''
            ? $settings['logo_url']
            : (Storage::disk('public')->exists('icon.png') ? asset('storage/icon.png') : asset('images/ctrlpanel_logo.png'));

        $settings['resolved_favicon'] = $settings['favicon_url'] !== ''
            ? $settings['favicon_url']
            : (Storage::disk('public')->exists('favicon.ico') ? asset('storage/favicon.ico') : asset('favicon.ico'));

        $settings['resolved_layout'] = in_array($settings['layout_mode'] ?? 'sidebar', ['sidebar', 'topnav', 'dock'], true)
            ? $settings['layout_mode']
            : 'sidebar';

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
