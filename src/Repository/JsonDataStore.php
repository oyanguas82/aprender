<?php
declare(strict_types=1);

namespace App\Repository;

use RuntimeException;

final readonly class JsonDataStore
{
    public function __construct(private string $filePath)
    {
    }

    /**
     * @return array<string, mixed>
     */
    public function read(): array
    {
        $this->ensureFileExists();

        $contents = file_get_contents($this->filePath);

        if ($contents === false || trim($contents) === '') {
            return $this->emptyData();
        }

        $data = json_decode($contents, true);

        return is_array($data) ? array_merge($this->emptyData(), $data) : $this->emptyData();
    }

    /**
     * @param callable(array<string, mixed>): array<string, mixed> $callback
     */
    public function update(callable $callback): void
    {
        $this->ensureFileExists();

        $handle = fopen($this->filePath, 'c+');

        if ($handle === false) {
            throw new RuntimeException('No se pudo abrir el archivo de almacenamiento.');
        }

        try {
            flock($handle, LOCK_EX);
            rewind($handle);

            $contents = stream_get_contents($handle);
            $current = is_string($contents) && trim($contents) !== ''
                ? json_decode($contents, true)
                : [];

            $next = $callback(is_array($current) ? array_merge($this->emptyData(), $current) : $this->emptyData());
            $encoded = json_encode(array_merge($this->emptyData(), $next), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

            if ($encoded === false) {
                throw new RuntimeException('No se pudo codificar el almacenamiento JSON.');
            }

            ftruncate($handle, 0);
            rewind($handle);
            fwrite($handle, $encoded);
            fflush($handle);
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    private function ensureFileExists(): void
    {
        $directory = dirname($this->filePath);

        if (! is_dir($directory) && ! mkdir($directory, 0775, true) && ! is_dir($directory)) {
            throw new RuntimeException('No se pudo crear la carpeta de almacenamiento.');
        }

        if (! is_file($this->filePath)) {
            file_put_contents($this->filePath, json_encode($this->emptyData(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function emptyData(): array
    {
        return [
            'learners' => [],
            'activity_results' => [],
            'imports' => [],
        ];
    }
}
