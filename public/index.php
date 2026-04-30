<?php
declare(strict_types=1);

if (! defined('APP_ASSET_PREFIX')) {
    define('APP_ASSET_PREFIX', '');
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$container = require __DIR__ . '/../bootstrap/app.php';
$router = require __DIR__ . '/../bootstrap/routes.php';
$route = (string) ($_GET['route'] ?? '/');

echo $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $route, $container);
