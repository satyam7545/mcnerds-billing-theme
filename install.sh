#!/usr/bin/env bash
set -euo pipefail

CTRLPANEL_DIR="${1:-/var/www/ctrlpanel}"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

if [[ ! -f "${CTRLPANEL_DIR}/artisan" ]]; then
  echo "Error: CtrlPanel not found at ${CTRLPANEL_DIR}" >&2
  exit 1
fi

SUDO=""
if [[ "${EUID:-$(id -u)}" -ne 0 ]]; then
  SUDO="sudo"
fi

echo "==> Installing McNerds Aurora into ${CTRLPANEL_DIR}..."

${SUDO} mkdir -p "${CTRLPANEL_DIR}/themes/aurora"
${SUDO} mkdir -p "${CTRLPANEL_DIR}/public/themes/aurora/uploads"
${SUDO} mkdir -p "${CTRLPANEL_DIR}/app/Http/Controllers/Admin"
${SUDO} mkdir -p "${CTRLPANEL_DIR}/app/Support"

${SUDO} cp -r "${SCRIPT_DIR}/themes/aurora/." "${CTRLPANEL_DIR}/themes/aurora/"
${SUDO} cp -r "${SCRIPT_DIR}/public/themes/aurora/." "${CTRLPANEL_DIR}/public/themes/aurora/"
${SUDO} cp "${SCRIPT_DIR}/overlay/app/Http/Controllers/Admin/AuroraCustomizerController.php" \
  "${CTRLPANEL_DIR}/app/Http/Controllers/Admin/AuroraCustomizerController.php"
${SUDO} cp "${SCRIPT_DIR}/overlay/app/Support/AuroraTheme.php" \
  "${CTRLPANEL_DIR}/app/Support/AuroraTheme.php"
${SUDO} cp "${SCRIPT_DIR}/overlay/routes/aurora.php" "${CTRLPANEL_DIR}/routes/aurora.php"

${SUDO} -u www-data php -r '
require $argv[1] . "/vendor/autoload.php";
$app = require $argv[1] . "/bootstrap/app.php";
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$settings = app(\App\Settings\GeneralSettings::class);
$settings->theme = "aurora";
$settings->save();
' "${CTRLPANEL_DIR}"

if [[ ! -f "${CTRLPANEL_DIR}/routes/web.php.aurora-bak" ]]; then
  ${SUDO} cp "${CTRLPANEL_DIR}/routes/web.php" "${CTRLPANEL_DIR}/routes/web.php.aurora-bak"
fi

if ! grep -q "routes/aurora.php" "${CTRLPANEL_DIR}/routes/web.php"; then
  ${SUDO} bash -c "cat >> '${CTRLPANEL_DIR}/routes/web.php' <<'EOF'

// McNerds Aurora Customizer Routes
if (file_exists(base_path('routes/aurora.php'))) {
    require base_path('routes/aurora.php');
}
EOF"
fi

${SUDO} chown -R www-data:www-data \
  "${CTRLPANEL_DIR}/themes/aurora" \
  "${CTRLPANEL_DIR}/public/themes/aurora" \
  "${CTRLPANEL_DIR}/app/Http/Controllers/Admin/AuroraCustomizerController.php" \
  "${CTRLPANEL_DIR}/app/Support/AuroraTheme.php" \
  "${CTRLPANEL_DIR}/routes/aurora.php" \
  "${CTRLPANEL_DIR}/storage"

${SUDO} -u www-data php "${CTRLPANEL_DIR}/artisan" view:clear
${SUDO} -u www-data php "${CTRLPANEL_DIR}/artisan" config:clear
${SUDO} -u www-data php "${CTRLPANEL_DIR}/artisan" route:clear
${SUDO} -u www-data php "${CTRLPANEL_DIR}/artisan" cache:clear

echo "==> McNerds Aurora installed and activated."
