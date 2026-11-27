<?php

/**
 * Vercel PHP Serverless Entry Point — Arahpulang Coffee
 *
 * On Vercel, /tmp is the only writable directory.
 * We copy the pre-seeded SQLite DB from the bundle into /tmp on cold start.
 */

define('LARAVEL_START', microtime(true));

// --- SQLite cold-start bootstrap for Vercel ---
$dbSource = __DIR__ . '/../database/database.sqlite';
$dbTarget = '/tmp/database.sqlite';

if (!file_exists($dbTarget) || filesize($dbTarget) < 4096) {
    if (file_exists($dbSource) && filesize($dbSource) > 4096) {
        // Seeded DB shipped with the bundle — copy to writable /tmp
        copy($dbSource, $dbTarget);
    } else {
        // No pre-seeded DB available; create empty and run migrations + seed
        touch($dbTarget);
    }
}

// Point Laravel at the /tmp copy via environment override
putenv('DB_DATABASE=' . $dbTarget);
$_ENV['DB_DATABASE'] = $dbTarget;
$_SERVER['DB_DATABASE'] = $dbTarget;

// Maintenance mode check
if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
)->send();

$kernel->terminate($request, $response);
