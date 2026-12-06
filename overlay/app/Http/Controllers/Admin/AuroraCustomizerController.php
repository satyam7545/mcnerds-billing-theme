<?php

namespace App\Http\Controllers\Admin;

use App\Constants\PermissionGroups;
use App\Http\Controllers\Controller;
use App\Support\AuroraTheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class AuroraCustomizerController extends Controller
{
    private function configPath(): string
    {
        return storage_path('app/aurora-theme.json');
    }

    private function authorizeSettings(): void
    {
        $user = auth()->user();
        abort_unless($user && $user->canAny(PermissionGroups::SETTINGS_PERMISSIONS), 403);
    }

    public function index(): View
    {
        $this->authorizeSettings();
        $settings = AuroraTheme::get();

        return view('admin.aurora.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->authorizeSettings();

        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:64'],
            'default_mode' => ['required', 'in:dark,light'],
            'layout_mode' => ['required', 'in:sidebar,topnav,dock'],
            'auth_layout' => ['required', 'in:split,centered,background'],
            'auth_headline' => ['required', 'string', 'max:140'],
            'auth_subtitle' => ['required', 'string', 'max:240'],
            'footer_text' => ['nullable', 'string', 'max:200'],
            'primary_start' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'primary_end' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'glass_blur' => ['required', 'integer', 'min:0', 'max:40'],
            'enable_command_palette' => ['nullable', 'boolean'],
            'custom_css' => ['nullable', 'string', 'max:12000'],
            'logo_url' => ['nullable', 'string', 'max:500'],
            'favicon_url' => ['nullable', 'string', 'max:500'],
            'auth_background_url' => ['nullable', 'string', 'max:500'],
            'logo_file' => ['nullable', 'image', 'max:4096'],
            'favicon_file' => ['nullable', 'file', 'mimes:ico,png,svg', 'max:1024'],
            'auth_bg_file' => ['nullable', 'image', 'max:6144'],
        ]);

        $current = AuroraTheme::get();
        $uploadDir = public_path('themes/aurora/uploads');
        File::ensureDirectoryExists($uploadDir);

        $logoUrl = $validated['logo_url'] ?? $current['logo_url'];
        if ($request->hasFile('logo_file')) {
            $file = $request->file('logo_file');
            $name = 'logo-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $name);
            $logoUrl = asset('themes/aurora/uploads/' . $name);
        }

        $faviconUrl = $validated['favicon_url'] ?? $current['favicon_url'];
        if ($request->hasFile('favicon_file')) {
            $file = $request->file('favicon_file');
            $name = 'favicon-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $name);
            $faviconUrl = asset('themes/aurora/uploads/' . $name);
        }

        $authBgUrl = $validated['auth_background_url'] ?? $current['auth_background_url'];
        if ($request->hasFile('auth_bg_file')) {
            $file = $request->file('auth_bg_file');
            $name = 'auth-bg-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $name);
            $authBgUrl = asset('themes/aurora/uploads/' . $name);
        }

        $payload = [
            'brand_name' => trim($validated['brand_name']),
            'default_mode' => $validated['default_mode'],
            'layout_mode' => $validated['layout_mode'],
            'auth_layout' => $validated['auth_layout'],
            'auth_headline' => trim($validated['auth_headline']),
            'auth_subtitle' => trim($validated['auth_subtitle']),
            'footer_text' => trim((string) ($validated['footer_text'] ?? '')),
            'primary_start' => strtoupper($validated['primary_start']),
            'primary_end' => strtoupper($validated['primary_end']),
            'accent_color' => strtoupper($validated['accent_color']),
            'glass_blur' => (int) $validated['glass_blur'],
            'enable_command_palette' => $request->boolean('enable_command_palette'),
            'custom_css' => (string) ($validated['custom_css'] ?? ''),
            'logo_url' => trim((string) $logoUrl),
            'favicon_url' => trim((string) $faviconUrl),
            'auth_background_url' => trim((string) $authBgUrl),
        ];

        $encoded = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        if ($encoded === false || File::put($this->configPath(), $encoded) === false) {
            return redirect()
                ->route('admin.aurora.index')
                ->with('error', 'Failed to write Aurora settings to storage/app/aurora-theme.json.');
        }

        return redirect()
            ->route('admin.aurora.index')
            ->with('success', 'McNerds Aurora appearance settings saved.');
    }

    public function export(): Response
    {
        $this->authorizeSettings();
        $payload = json_encode(AuroraTheme::get(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        return response($payload ?: '{}', 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="aurora-theme.json"',
        ]);
    }

    public function import(Request $request): RedirectResponse
    {
        $this->authorizeSettings();

        $request->validate([
            'settings_file' => ['required', 'file', 'mimes:json,txt', 'max:512'],
        ]);

        $raw = File::get($request->file('settings_file')->getRealPath());
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return redirect()
                ->route('admin.aurora.index')
                ->with('error', 'Invalid JSON file. Could not import Aurora settings.');
        }

        $allowed = array_intersect_key($decoded, AuroraTheme::defaults());
        $merged = array_merge(AuroraTheme::defaults(), $allowed);
        File::put($this->configPath(), json_encode($merged, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return redirect()
            ->route('admin.aurora.index')
            ->with('success', 'Imported McNerds Aurora settings from JSON.');
    }

    public function reset(): RedirectResponse
    {
        $this->authorizeSettings();

        if (File::exists($this->configPath())) {
            File::delete($this->configPath());
        }

        return redirect()
            ->route('admin.aurora.index')
            ->with('success', 'McNerds Aurora settings reset to defaults.');
    }
}
