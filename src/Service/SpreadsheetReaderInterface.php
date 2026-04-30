<?php
declare(strict_types=1);

namespace App\Service;

interface SpreadsheetReaderInterface
{
    /**
     * @return list<array<int, string>>
     */
    public function read(string $filePath): array;

    /**
     * @return list<string>
     */
    public function supportedExtensions(): array;
}
