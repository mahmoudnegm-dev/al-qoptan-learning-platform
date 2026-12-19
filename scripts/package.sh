#!/usr/bin/env bash
# Builds the update bundle for the InfinityFree host (no SSH, no composer there).
# Usage: bash scripts/package.sh
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
OUT="$ROOT/build"
STAGE="$OUT/stage"
TOKEN="$(openssl rand -hex 16 2>/dev/null || date +%s | sha1sum | cut -c1-32)"

rm -rf "$STAGE" "$OUT/captain-update.zip"
mkdir -p "$STAGE"

# Application code and views that changed; vendor/ is already installed on the host.
for dir in app resources routes database/migrations public/css public/js public/vendor public/img bootstrap; do
  [ -d "$ROOT/$dir" ] && mkdir -p "$STAGE/$dir" && cp -R "$ROOT/$dir/." "$STAGE/$dir/"
done
cp "$ROOT/.env.example" "$STAGE/.env.example" 2>/dev/null || true

# One-shot upgrade script, uploaded next to the archive, run once, then deleted.
cat > "$OUT/_upgrade.php" <<PHP
<?php
// One-shot update runner. Delete this file after a successful run.
\$token = '${TOKEN}';
if ((\$_GET['token'] ?? '') !== \$token) { http_response_code(403); exit('forbidden'); }

\$base = __DIR__;
\$zip  = \$base.'/captain-update.zip';
if (! is_file(\$zip)) { exit(json_encode(['ok' => false, 'error' => 'archive missing'])); }

\$zip = new ZipArchive();
if (\$zip->open(\$base.'/captain-update.zip') !== true) { exit(json_encode(['ok' => false, 'error' => 'cannot open archive'])); }
\$zip->extractTo(\$base);
\$zip->close();

require \$base.'/vendor/autoload.php';
\$app = require \$base.'/bootstrap/app.php';
\$kernel = \$app->make(Illuminate\Contracts\Console\Kernel::class);
\$kernel->bootstrap();

\$out = ['ok' => true, 'steps' => []];

try {
    Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    \$out['steps']['migrate'] = trim(Illuminate\Support\Facades\Artisan::output());

    // Backfill: one subject per grade, and link that grade's units to it.
    \$created = 0;
    foreach (App\Models\Grade::orderBy('position')->get() as \$grade) {
        \$subject = App\Models\Subject::firstOrCreate(
            ['slug' => 'social-'.\$grade->slug],
            [
                'grade_id' => \$grade->id,
                'name' => 'الدراسات الاجتماعية',
                'description' => 'منهج الدراسات الاجتماعية ل'.\$grade->name.' — شرح وافي، وحدات مرتبة، ودروس بالفيديو والموارد.',
                'icon' => 'globe',
                'color' => 'cyan',
                'position' => 1,
            ]
        );
        \$created += \$subject->wasRecentlyCreated ? 1 : 0;
        App\Models\Unit::where('grade_id', \$grade->id)->whereNull('subject_id')->update(['subject_id' => \$subject->id]);
    }
    \$out['steps']['subjects_created'] = \$created;

    Illuminate\Support\Facades\Artisan::call('view:clear');
    Illuminate\Support\Facades\Artisan::call('config:clear');
    Illuminate\Support\Facades\Artisan::call('cache:clear');
    \$out['steps']['caches'] = 'cleared';
} catch (Throwable \$e) {
    \$out['ok'] = false;
    \$out['error'] = \$e->getMessage();
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode(\$out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
PHP

cd "$STAGE" && zip -qr "$OUT/captain-update.zip" . -x '*.DS_Store'
cd "$ROOT"
echo "bundle: $OUT/captain-update.zip"
echo "runner: $OUT/_upgrade.php  (upload both, then open /_upgrade.php?token=...)"
echo "token:  $TOKEN"
