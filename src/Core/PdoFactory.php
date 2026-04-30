<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use RuntimeException;

final readonly class PdoFactory
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(private array $config)
    {
    }

    public function create(): PDO
    {
        $host = (string) ($this->config['host'] ?? 'localhost');
        $port = (int) ($this->config['port'] ?? 3306);
        $database = (string) ($this->config['database'] ?? '');
        $charset = (string) ($this->config['charset'] ?? 'utf8mb4');
        $username = (string) ($this->config['username'] ?? '');
        $password = (string) ($this->config['password'] ?? '');

        $dsn = "mysql:host={$host};port={$port};dbname={$database};charset={$charset}";
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        if (($this->config['auto_migrate'] ?? true) === true) {
            $this->migrate($pdo);
        }

        return $pdo;
    }

    private function migrate(PDO $pdo): void
    {
        $schemaFile = (string) ($this->config['schema_file'] ?? '');

        if ($schemaFile === '' || ! is_file($schemaFile)) {
            throw new RuntimeException('No se encontro el archivo schema.sql.');
        }

        $schema = file_get_contents($schemaFile);

        if ($schema === false) {
            throw new RuntimeException('No se pudo leer schema.sql.');
        }

        foreach ($this->splitStatements($schema) as $statement) {
            $pdo->exec($statement);
        }
    }

    /**
     * @return list<string>
     */
    private function splitStatements(string $schema): array
    {
        $parts = array_filter(
            array_map('trim', explode(';', $schema)),
            static fn (string $statement): bool => $statement !== ''
        );

        return array_values($parts);
    }
}
