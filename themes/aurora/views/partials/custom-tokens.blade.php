@php($auroraSettings = \App\Support\AuroraTheme::get())
<meta name="color-scheme" content="dark light">
<script>
(function(){
  var def = @json($auroraSettings['default_mode'] === 'light' ? 'light' : 'dark');
  var mode = def;
  try {
    var saved = localStorage.getItem('aurora_color_mode');
    if (saved === 'light' || saved === 'dark') mode = saved;
  } catch (e) {}
  document.documentElement.dataset.auroraDefaultMode = def;
  document.documentElement.dataset.auroraTheme = mode;
  var m = document.querySelector('meta[name="color-scheme"]');
  if (m) m.setAttribute('content', mode);
})();
</script>
<style id="aurora-custom-tokens">
:root {
  --aurora-primary-start: {{ $auroraSettings['primary_start'] }};
  --aurora-primary-end: {{ $auroraSettings['primary_end'] }};
  --aurora-accent: {{ $auroraSettings['accent_color'] }};
  --aurora-blur: {{ (int) ($auroraSettings['glass_blur'] ?? 18) }}px;
}
@if (!empty($auroraSettings['auth_background_url']))
body.login-page,
body.register-page {
  background-image: linear-gradient(rgba(9, 8, 23, 0.72), rgba(9, 8, 23, 0.84)), url('{{ $auroraSettings['auth_background_url'] }}') !important;
  background-size: cover !important;
  background-position: center !important;
}
@endif
@if (!empty($auroraSettings['custom_css']))
{!! \App\Support\AuroraTheme::sanitizeCss($auroraSettings['custom_css']) !!}
@endif
</style>
