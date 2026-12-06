#!/usr/bin/env bash
set -euo pipefail

CTRLPANEL_DIR="${1:-/var/www/ctrlpanel}"

if [[ ! -f "${CTRLPANEL_DIR}/artisan" ]]; then
  echo "Error: CtrlPanel not found at ${CTRLPANEL_DIR}" >&2
  exit 1
fi

SUDO=""
if [[ "${EUID:-$(id -u)}" -ne 0 ]]; then
  SUDO="sudo"
fi

echo "==> Uninstalling McNerds Aurora from ${CTRLPANEL_DIR}..."

${SUDO} -u www-data php -r '
require $argv[1] . "/vendor/autoload.php";
$app = require $argv[1] . "/bootstrap/app.php";
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$settings = app(\App\Settings\GeneralSettings::class);
$settings->theme = "default";
$settings->save();
' "${CTRLPANEL_DIR}"

${SUDO} php -r '
$file = $argv[1];
$content = file_get_contents($file);
$pattern = "/\R*\/\/ McNerds Aurora Customizer Routes\Rif \(file_exists\(base_path\('\''routes\/aurora\.php'\''\)\)\) \{\R\s*require base_path\('\''routes\/aurora\.php'\''\);\R\}\R*/";
$updated = preg_replace($pattern, "\n", $content);
if ($updated !== null) {
    file_put_contents($file, $updated);
}
' "${CTRLPANEL_DIR}/routes/web.php"

${SUDO} rm -rf "${CTRLPANEL_DIR}/themes/aurora" \
  "${CTRLPANEL_DIR}/public/themes/aurora" \
  "${CTRLPANEL_DIR}/app/Http/Controllers/Admin/AuroraCustomizerController.php" \
  "${CTRLPANEL_DIR}/app/Support/AuroraTheme.php" \
  "${CTRLPANEL_DIR}/routes/aurora.php"

${SUDO} -u www-data php "${CTRLPANEL_DIR}/artisan" view:clear
${SUDO} -u www-data php "${CTRLPANEL_DIR}/artisan" config:clear
${SUDO} -u www-data php "${CTRLPANEL_DIR}/artisan" route:clear
${SUDO} -u www-data php "${CTRLPANEL_DIR}/artisan" cache:clear

echo "==> McNerds Aurora uninstalled and default theme restored."
