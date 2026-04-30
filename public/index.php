<?php
declare(strict_types=1);

use App\Controller\HomeController;

if (! defined('APP_ASSET_PREFIX')) {
    define('APP_ASSET_PREFIX', '');
}

$container = require __DIR__ . '/../bootstrap/app.php';

echo $container->get(HomeController::class)->index();
