<?php
declare(strict_types=1);

namespace App\Service;

use RuntimeException;

final class SimpleZipReader
{
    /** @var array<string, array{method: int, compressed_size: int, local_offset: int}> */
    private array $entries = [];

    private string $contents;

    public function __construct(string $filePath)
    {
        $contents = file_get_contents($filePath);

        if ($contents === false) {
            throw new RuntimeException('No se pudo leer el archivo comprimido.');
        }

        $this->contents = $contents;
        $this->readCentralDirectory();
    }

    public function get(string $path): ?string
    {
        $entry = $this->entries[$path] ?? null;

        if ($entry === null) {
            return null;
        }

        $localOffset = $entry['local_offset'];

        if (substr($this->contents, $localOffset, 4) !== "PK\x03\x04") {
            throw new RuntimeException("Entrada ZIP invalida: {$path}.");
        }

        $fileNameLength = $this->u16($localOffset + 26);
        $extraLength = $this->u16($localOffset + 28);
        $dataOffset = $localOffset + 30 + $fileNameLength + $extraLength;
        $compressed = substr($this->contents, $dataOffset, $entry['compressed_size']);

        if ($entry['method'] === 0) {
            return $compressed;
        }

        if ($entry['method'] === 8) {
            $decompressed = gzinflate($compressed);

            if ($decompressed === false) {
                throw new RuntimeException("No se pudo descomprimir {$path}.");
            }

            return $decompressed;
        }

        throw new RuntimeException("Metodo de compresion ZIP no soportado en {$path}.");
    }

    private function readCentralDirectory(): void
    {
        $eocdOffset = $this->findEndOfCentralDirectory();
        $entryCount = $this->u16($eocdOffset + 10);
        $centralOffset = $this->u32($eocdOffset + 16);
        $cursor = $centralOffset;

        for ($i = 0; $i < $entryCount; $i++) {
            if (substr($this->contents, $cursor, 4) !== "PK\x01\x02") {
                throw new RuntimeException('Directorio central ZIP invalido.');
            }

            $method = $this->u16($cursor + 10);
            $compressedSize = $this->u32($cursor + 20);
            $fileNameLength = $this->u16($cursor + 28);
            $extraLength = $this->u16($cursor + 30);
            $commentLength = $this->u16($cursor + 32);
            $localOffset = $this->u32($cursor + 42);
            $fileName = substr($this->contents, $cursor + 46, $fileNameLength);

            $this->entries[$fileName] = [
                'method' => $method,
                'compressed_size' => $compressedSize,
                'local_offset' => $localOffset,
            ];

            $cursor += 46 + $fileNameLength + $extraLength + $commentLength;
        }
    }

    private function findEndOfCentralDirectory(): int
    {
        $maxLength = min(strlen($this->contents), 65557);
        $tail = substr($this->contents, -$maxLength);
        $position = strrpos($tail, "PK\x05\x06");

        if ($position === false) {
            throw new RuntimeException('El archivo no parece ser un .xlsx valido.');
        }

        return strlen($this->contents) - $maxLength + $position;
    }

    private function u16(int $offset): int
    {
        $value = unpack('v', substr($this->contents, $offset, 2));

        return (int) ($value[1] ?? 0);
    }

    private function u32(int $offset): int
    {
        $value = unpack('V', substr($this->contents, $offset, 4));

        return (int) ($value[1] ?? 0);
    }
}
