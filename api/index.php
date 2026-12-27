<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Vercel serverless entry point
|--------------------------------------------------------------------------
|
| Vercel's filesystem is read-only except for /tmp. The seeded SQLite
| database is copied to a writable location on cold start and Laravel
| caches / uploaded files are pointed at /tmp through environment
| variables (see vercel.json).
|
*/

$databasePath = getenv('DB_DATABASE') ?: '/tmp/database.sqlite';
$seedDatabase = __DIR__.'/../database/seed.sqlite';

if (! is_file($databasePath) && is_file($seedDatabase)) {
    @mkdir(dirname($databasePath), 0777, true);

    if (! copy($seedDatabase, $databasePath)) {
        error_log('Vercel bootstrap: failed to copy seeded SQLite database to '.$databasePath);
    }
}

$writableDirectories = array_filter([
    getenv('VIEW_COMPILED_PATH'),
    getenv('FILESYSTEM_PUBLIC_ROOT'),
    getenv('FILESYSTEM_LOCAL_ROOT'),
]);

foreach ($writableDirectories as $directory) {
    if (! is_dir($directory)) {
        @mkdir($directory, 0777, true);
    }
}

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
