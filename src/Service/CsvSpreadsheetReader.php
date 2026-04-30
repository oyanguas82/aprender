<?php
declare(strict_types=1);

namespace App\Service;

use RuntimeException;

final class CsvSpreadsheetReader implements SpreadsheetReaderInterface
{
    public function read(string $filePath): array
    {
        $handle = fopen($filePath, 'rb');

        if ($handle === false) {
            throw new RuntimeException('No se pudo leer el archivo CSV.');
        }

        $rows = [];

        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            $rows[] = array_map(static fn (mixed $value): string => trim((string) $value), $row);
        }

        fclose($handle);

        return $rows;
    }

    public function supportedExtensions(): array
    {
        return ['csv'];
    }
}
