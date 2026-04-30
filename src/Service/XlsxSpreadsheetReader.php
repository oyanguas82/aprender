<?php
declare(strict_types=1);

namespace App\Service;

use RuntimeException;
use SimpleXMLElement;

final class XlsxSpreadsheetReader implements SpreadsheetReaderInterface
{
    public function read(string $filePath): array
    {
        $zip = new SimpleZipReader($filePath);
        $sharedStrings = $this->readSharedStrings($zip);
        $sheetPath = $this->firstSheetPath($zip);
        $sheetXml = $zip->get($sheetPath);

        if ($sheetXml === null) {
            throw new RuntimeException('No se encontro la primera hoja del archivo.');
        }

        return $this->readSheet($sheetXml, $sharedStrings);
    }

    public function supportedExtensions(): array
    {
        return ['xlsx'];
    }

    /**
     * @return list<string>
     */
    private function readSharedStrings(SimpleZipReader $zip): array
    {
        $xml = $zip->get('xl/sharedStrings.xml');

        if ($xml === null) {
            return [];
        }

        $shared = $this->xml($xml);
        $strings = [];

        foreach ($shared->si as $item) {
            $text = '';

            if (isset($item->t)) {
                $text = (string) $item->t;
            } else {
                foreach ($item->r as $run) {
                    $text .= (string) $run->t;
                }
            }

            $strings[] = $text;
        }

        return $strings;
    }

    private function firstSheetPath(SimpleZipReader $zip): string
    {
        $workbookXml = $zip->get('xl/workbook.xml');
        $relationsXml = $zip->get('xl/_rels/workbook.xml.rels');

        if ($workbookXml === null || $relationsXml === null) {
            return 'xl/worksheets/sheet1.xml';
        }

        $workbook = $this->xml($workbookXml);
        $relations = $this->xml($relationsXml);
        $sheet = $workbook->sheets->sheet[0] ?? null;

        if (! $sheet instanceof SimpleXMLElement) {
            return 'xl/worksheets/sheet1.xml';
        }

        $attributes = $sheet->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships');
        $relationshipId = (string) ($attributes['id'] ?? '');

        if ($relationshipId === '') {
            return 'xl/worksheets/sheet1.xml';
        }

        foreach ($relations->Relationship as $relation) {
            $attrs = $relation->attributes();

            if ((string) ($attrs['Id'] ?? '') === $relationshipId) {
                $target = (string) ($attrs['Target'] ?? 'worksheets/sheet1.xml');
                $target = ltrim($target, '/');

                return str_starts_with($target, 'xl/') ? $target : 'xl/' . $target;
            }
        }

        return 'xl/worksheets/sheet1.xml';
    }

    /**
     * @param list<string> $sharedStrings
     * @return list<array<int, string>>
     */
    private function readSheet(string $sheetXml, array $sharedStrings): array
    {
        $sheet = $this->xml($sheetXml);
        $rows = [];

        foreach ($sheet->sheetData->row as $row) {
            $values = [];

            foreach ($row->c as $cell) {
                $attributes = $cell->attributes();
                $reference = (string) ($attributes['r'] ?? '');
                $type = (string) ($attributes['t'] ?? '');
                $columnIndex = $this->columnIndex($reference);
                $values[$columnIndex] = $this->cellValue($cell, $type, $sharedStrings);
            }

            if ($values === []) {
                continue;
            }

            ksort($values);
            $max = max(array_keys($values));
            $normalized = [];

            for ($i = 0; $i <= $max; $i++) {
                $normalized[] = trim((string) ($values[$i] ?? ''));
            }

            $rows[] = $normalized;
        }

        return $rows;
    }

    /**
     * @param list<string> $sharedStrings
     */
    private function cellValue(SimpleXMLElement $cell, string $type, array $sharedStrings): string
    {
        if ($type === 's') {
            $index = (int) ($cell->v ?? -1);

            return $sharedStrings[$index] ?? '';
        }

        if ($type === 'inlineStr') {
            return (string) ($cell->is->t ?? '');
        }

        return (string) ($cell->v ?? '');
    }

    private function columnIndex(string $reference): int
    {
        preg_match('/^[A-Z]+/i', $reference, $matches);
        $letters = strtoupper($matches[0] ?? 'A');
        $index = 0;

        foreach (str_split($letters) as $letter) {
            $index = ($index * 26) + (ord($letter) - 64);
        }

        return $index - 1;
    }

    private function xml(string $xml): SimpleXMLElement
    {
        $element = simplexml_load_string($xml);

        if (! $element instanceof SimpleXMLElement) {
            throw new RuntimeException('El archivo contiene XML invalido.');
        }

        return $element;
    }
}
