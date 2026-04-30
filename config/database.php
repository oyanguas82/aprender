<?php
declare(strict_types=1);

$localConfigFile = __DIR__ . '/local.php';
$localConfig = is_file($localConfigFile) ? require $localConfigFile : [];
$databaseConfig = is_array($localConfig['database'] ?? null) ? $localConfig['database'] : [];
$autoMigrate = $databaseConfig['auto_migrate'] ?? getenv('DB_AUTO_MIGRATE') ?: true;

return [
    'driver' => ($databaseConfig['driver'] ?? getenv('DB_DRIVER')) ?: 'json',
    'host' => ($databaseConfig['host'] ?? getenv('DB_HOST')) ?: 'localhost',
    'port' => (int) (($databaseConfig['port'] ?? getenv('DB_PORT')) ?: 3306),
    'database' => ($databaseConfig['database'] ?? getenv('DB_DATABASE')) ?: 'u631215701_aprender',
    'username' => ($databaseConfig['username'] ?? getenv('DB_USERNAME')) ?: 'u631215701_instructor',
    'password' => ($databaseConfig['password'] ?? getenv('DB_PASSWORD')) ?: '',
    'charset' => ($databaseConfig['charset'] ?? getenv('DB_CHARSET')) ?: 'utf8mb4',
    'auto_migrate' => filter_var($autoMigrate, FILTER_VALIDATE_BOOLEAN),
    'schema_file' => __DIR__ . '/../database/schema.sql',
];
