<?php
if (($_GET['token'] ?? '') !== '072ed0de98e724f095eb49b9') { http_response_code(403); exit('no'); }
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$o=[];
foreach (['view:clear','config:clear','route:clear','cache:clear'] as $c) { try { Illuminate\Support\Facades\Artisan::call($c); $o[$c]=trim(Illuminate\Support\Facades\Artisan::output()); } catch (Throwable $e) { $o[$c]='ERR '.$e->getMessage(); } }
header('Content-Type: application/json'); echo json_encode($o, JSON_UNESCAPED_UNICODE);
