<?php
declare(strict_types=1);

$localConfigFile = __DIR__ . '/local.php';
$localConfig = is_file($localConfigFile) ? require $localConfigFile : [];
$appConfig = is_array($localConfig['app'] ?? null) ? $localConfig['app'] : [];

return [
    'instructor_pin' => ($appConfig['instructor_pin'] ?? getenv('INSTRUCTOR_PIN')) ?: '1234',
    'storage_file' => __DIR__ . '/../storage/app.json',
    'upload_directory' => __DIR__ . '/../storage/uploads',
];
