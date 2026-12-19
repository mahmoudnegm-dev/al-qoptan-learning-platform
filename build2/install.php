<?php
// One-shot installer for the new InfinityFree account. Delete after a successful run.
$token = '072ed0de98e724f095eb49b9';
if (($_GET['token'] ?? '') !== $token) { http_response_code(403); exit('forbidden'); }

$base = __DIR__;
$zipPath = $base.'/install-bundle.zip';
$out = ['ok' => true, 'steps' => []];

if (! is_file($zipPath)) {
    $parts = glob(__DIR__.'/part.*');
    sort($parts);
    if (count($parts) === 0) { exit(json_encode(['ok' => false, 'error' => 'bundle missing'])); }
    $fh = fopen($zipPath, 'wb');
    foreach ($parts as $part) {
        $in = fopen($part, 'rb');
        stream_copy_to_stream($in, $fh);
        fclose($in);
        @unlink($part);
    }
    fclose($fh);
    $out['steps'][] = 'assembled from '.count($parts).' parts';
}

if (! is_file($zipPath)) { exit(json_encode(['ok' => false, 'error' => 'bundle missing'])); }

$zip = new ZipArchive();
if ($zip->open($zipPath) !== true) { exit(json_encode(['ok' => false, 'error' => 'cannot open bundle'])); }
$zip->extractTo($base);
$zip->close();
$out['steps'][] = 'extracted';

@unlink($base.'/install-bundle.zip');

$env = "APP_NAME=\"Captain Learning Academy\"\n"
    ."APP_ENV=production\n"
    ."APP_KEY=\n"
    ."APP_DEBUG=false\n"
    ."APP_URL=https://alqobtan-academy.infinityfreeapp.com\n"
    ."APP_TIMEZONE=Africa/Cairo\n"
    ."APP_LOCALE=ar\n"
    ."DB_CONNECTION=sqlite\n"
    ."DB_DATABASE={$base}/database/database.sqlite\n"
    ."SESSION_DRIVER=file\n"
    ."CACHE_STORE=file\n"
    ."QUEUE_CONNECTION=sync\n"
    ."MAIL_MAILER=log\n"
    ."LOG_CHANNEL=stack\n"
    ."LOG_LEVEL=error\n";
file_put_contents($base.'/.env', $env);

if (! is_file($base.'/database/database.sqlite')) { touch($base.'/database/database.sqlite'); }

foreach (['storage/framework/sessions','storage/framework/views','storage/framework/cache/data','storage/logs','storage/app/public','bootstrap/cache','database'] as $dir) {
    @mkdir($base.'/'.$dir, 0755, true);
    @chmod($base.'/'.$dir, 0777);
}

require $base.'/vendor/autoload.php';
$app = require $base.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    Illuminate\Support\Facades\Artisan::call('key:generate', ['--force' => true]);
    $out['steps'][] = 'key';

    Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    $out['steps'][] = 'migrated';

    Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
    $out['steps'][] = 'seeded';

    $pw = (string) ($_GET['pw'] ?? '');
    if (strlen($pw) >= 8) {
        $admin = App\Models\User::where('role', 'admin')->first();
        if ($admin) { $admin->update(['password' => $pw]); $out['steps'][] = 'admin password set'; }
    }

    foreach (['view:clear','config:clear','route:clear','cache:clear'] as $cmd) {
        try { Illuminate\Support\Facades\Artisan::call($cmd); } catch (Throwable $e) {}
    }
    $out['steps'][] = 'caches cleared';

    $out['counts'] = [
        'grades' => App\Models\Grade::count(),
        'subjects' => App\Models\Subject::count(),
        'lessons' => App\Models\Lesson::count(),
        'videos' => App\Models\Video::count(),
        'admins' => App\Models\User::where('role','admin')->count(),
    ];
} catch (Throwable $e) {
    $out['ok'] = false;
    $out['error'] = $e->getMessage();
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
