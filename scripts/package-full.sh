#!/usr/bin/env bash
# Full install bundle for a fresh InfinityFree account (app + vendor + public at the root).
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
OUT="$ROOT/build2"
STAGE="$OUT/stage"
TOKEN="$(head -c 24 /dev/urandom | od -An -tx1 | tr -d ' \n')"

rm -rf "$STAGE" "$OUT/install-bundle.zip"
mkdir -p "$STAGE"
cp -R "$ROOT/app" "$ROOT/bootstrap" "$ROOT/config" "$ROOT/database" "$ROOT/resources" "$ROOT/routes" "$ROOT/storage" "$ROOT/artisan" "$ROOT/composer.json" "$ROOT/composer.lock" "$STAGE"/
cp -R "$ROOT/public/." "$STAGE"/
cp "$ROOT/public/assets/lib/"*.js "$STAGE/assets/lib/" 2>/dev/null || true

# index.php at the web root instead of public/
sed -e "s#__DIR__.'/../vendor/autoload.php'#__DIR__.'/vendor/autoload.php'#" \
    -e "s#__DIR__.'/../bootstrap/app.php'#__DIR__.'/bootstrap/app.php'#" \
    "$ROOT/public/index.php" > "$STAGE/index.php"
cp "$ROOT/public/.htaccess" "$STAGE/.htaccess"

cd "$STAGE" && ~/bin/php /tmp/composer.phar install --no-dev --optimize-autoloader --no-interaction --quiet
cd "$STAGE" && zip -qr "$OUT/install-bundle.zip" . -x '*.DS_Store'
cd "$ROOT"
echo "bundle: $OUT/install-bundle.zip  ($(du -h "$OUT/install-bundle.zip" | cut -f1))"
echo "token:  $TOKEN"
echo "Split for upload: split -b 2m $OUT/install-bundle.zip $OUT/part."
