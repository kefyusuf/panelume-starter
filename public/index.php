<?php

declare(strict_types=1);

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));
$maintenanceFile = dirname(__DIR__).'/storage/framework/maintenance.php';
if (is_file($maintenanceFile)) {
    require $maintenanceFile;
}
require dirname(__DIR__).'/vendor/autoload.php';
$application = require dirname(__DIR__).'/bootstrap/app.php';
$application->handleRequest(Request::capture());
