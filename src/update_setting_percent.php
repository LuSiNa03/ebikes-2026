<?php
define('LARAVEL_START', microtime(true));
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

\Illuminate\Support\Facades\DB::table('settings')->updateOrInsert(
    ['key' => 'markup_fee'],
    ['label' => 'Biaya Aplikasi Platform (Markup)', 'value' => '10']
);
echo "Database markup_fee updated to 10% successfully using DB facade.\n";
