<?php

namespace App\Http\Controllers\Admin;

use App\Constants\PermissionGroups;
use App\Http\Controllers\Controller;
use App\Support\AuroraTheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class AuroraCustomizerController extends Controller
{
    private const IMAGE_EXTENSIONS = ['png', 'jpg', 'jpeg', 'webp', 'gif'];
    private const FAVICON_EXTENSIONS = ['ico', 'png'];

    private function configPath(): string
    {
        return storage_path('app/aurora-theme.json');
    }

    private function authorizeSettings(): void
    {
        $user = auth()->user();
        abort_unless($user && $user->canAny(PermissionGroups::SETTINGS_PERMISSIONS), 403);
    }

    private function baseRules(): array
    {
        return [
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
        ];
    }

    private function storeUpload($file, string $prefix, string $uploadDir, array $allowedExtensions): ?string
    {
        $ext = strtolower((string) ($file->guessExtension() ?: $file->getClientOriginalExtension()));
        if (!in_array($ext, $allowedExtensions, true)) {
            return null;
        }

        $name = $prefix . '-' . bin2hex(random_bytes(8)) . '.' . $ext;
        $file->move($uploadDir, $name);

        return asset('themes/aurora/uploads/' . $name);
    }

    private function buildPayload(array $validated, string $logoUrl, string $faviconUrl, string $authBgUrl, bool $cmdkEnabled): array
    {
        $defaults = AuroraTheme::defaults();

        return [
            'brand_name' => trim($validated['brand_name']),
            'default_mode' => $validated['default_mode'],
            'layout_mode' => $validated['layout_mode'],
            'auth_layout' => $validated['auth_layout'],
            'auth_headline' => trim($validated['auth_headline']),
            'auth_subtitle' => trim($validated['auth_subtitle']),
            'footer_text' => trim((string) ($validated['footer_text'] ?? '')),
            'primary_start' => AuroraTheme::sanitizeHex($validated['primary_start'], $defaults['primary_start']),
            'primary_end' => AuroraTheme::sanitizeHex($validated['primary_end'], $defaults['primary_end']),
            'accent_color' => AuroraTheme::sanitizeHex($validated['accent_color'], $defaults['accent_color']),
            'glass_blur' => max(0, min(40, (int) $validated['glass_blur'])),
            'enable_command_palette' => $cmdkEnabled,
            'custom_css' => AuroraTheme::sanitizeCss((string) ($validated['custom_css'] ?? '')),
            'logo_url' => AuroraTheme::safeUrl($logoUrl),
            'favicon_url' => AuroraTheme::safeUrl($faviconUrl),
            'auth_background_url' => AuroraTheme::safeUrl($authBgUrl),
        ];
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

        $validated = $request->validate(array_merge($this->baseRules(), [
            'logo_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,gif', 'max:4096'],
            'favicon_file' => ['nullable', 'file', 'mimes:ico,png', 'max:1024'],
            'auth_bg_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,gif', 'max:6144'],
        ]));

        $current = AuroraTheme::get();
        $uploadDir = public_path('themes/aurora/uploads');
        File::ensureDirectoryExists($uploadDir);

        $logoUrl = $validated['logo_url'] ?? $current['logo_url'];
        if ($request->hasFile('logo_file')) {
            $stored = $this->storeUpload($request->file('logo_file'), 'logo', $uploadDir, self::IMAGE_EXTENSIONS);
            if ($stored !== null) {
                $logoUrl = $stored;
            }
        }

        $faviconUrl = $validated['favicon_url'] ?? $current['favicon_url'];
        if ($request->hasFile('favicon_file')) {
            $stored = $this->storeUpload($request->file('favicon_file'), 'favicon', $uploadDir, self::FAVICON_EXTENSIONS);
            if ($stored !== null) {
                $faviconUrl = $stored;
            }
        }

        $authBgUrl = $validated['auth_background_url'] ?? $current['auth_background_url'];
        if ($request->hasFile('auth_bg_file')) {
            $stored = $this->storeUpload($request->file('auth_bg_file'), 'auth-bg', $uploadDir, self::IMAGE_EXTENSIONS);
            if ($stored !== null) {
                $authBgUrl = $stored;
            }
        }

        $payload = $this->buildPayload(
            $validated,
            (string) $logoUrl,
            (string) $faviconUrl,
            (string) $authBgUrl,
            $request->boolean('enable_command_palette')
        );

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

        $candidate = array_merge(AuroraTheme::defaults(), array_intersect_key($decoded, AuroraTheme::defaults()));
        $validator = Validator::make($candidate, $this->baseRules());
        if ($validator->fails()) {
            return redirect()
                ->route('admin.aurora.index')
                ->withErrors($validator)
                ->with('error', 'Imported JSON failed Aurora validation.');
        }

        $validated = $validator->validated();
        $payload = $this->buildPayload(
            $validated,
            (string) ($validated['logo_url'] ?? ''),
            (string) ($validated['favicon_url'] ?? ''),
            (string) ($validated['auth_background_url'] ?? ''),
            (bool) ($candidate['enable_command_palette'] ?? true)
        );

        $encoded = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        if ($encoded === false || File::put($this->configPath(), $encoded) === false) {
            return redirect()
                ->route('admin.aurora.index')
                ->with('error', 'Failed to write imported Aurora settings.');
        }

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
