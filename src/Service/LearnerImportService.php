<?php
declare(strict_types=1);

namespace App\Service;

use App\Domain\ImportReport;
use App\Domain\Learner;
use App\Repository\LearnerRepositoryInterface;
use RuntimeException;

final readonly class LearnerImportService
{
    /** @var array<string, list<string>> */
    private const HEADER_ALIASES = [
        'document' => ['documento', 'numero de documento', 'número de documento', 'num documento', 'no documento', 'nro documento', 'identificacion', 'identificación', 'cedula', 'cédula'],
        'first_name' => ['nombre', 'nombres'],
        'last_name' => ['apellidos', 'apellido'],
        'status' => ['estado'],
        'birth_date' => ['fecha de nacimiento', 'fecha nacimiento', 'nacimiento'],
        'phone' => ['celular', 'telefono', 'teléfono'],
        'email' => ['correo electronico', 'correo electrónico', 'email', 'correo'],
        'address' => ['direccion de residencia', 'dirección de residencia', 'direccion', 'dirección'],
        'eps' => ['eps'],
        'population_type' => ['tipo de poblacion', 'tipo de población'],
        'vulnerability_type' => ['tipo de vulnerabilidad'],
        'disability' => ['discapacidad'],
    ];

    /** @var list<string> */
    private const REQUIRED_FIELDS = [
        'document',
        'first_name',
        'last_name',
        'status',
        'birth_date',
        'phone',
        'email',
        'address',
        'eps',
        'population_type',
        'vulnerability_type',
        'disability',
    ];

    /**
     * @param list<SpreadsheetReaderInterface> $readers
     */
    public function __construct(
        private LearnerRepositoryInterface $learnerRepository,
        private array $readers,
        private string $uploadDirectory
    ) {
    }

    /**
     * @param array<string, mixed> $file
     */
    public function import(array $file): ImportReport
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return new ImportReport(0, 0, 0, ['No se recibio un archivo valido.']);
        }

        $originalName = (string) ($file['name'] ?? '');
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $reader = $this->readerFor($extension);

        if ($reader === null) {
            return new ImportReport(0, 0, 0, ['Formato no soportado. Usa .xlsx o .csv.']);
        }

        $uploadedPath = $this->moveUpload($file, $extension);
        $rows = $reader->read($uploadedPath);

        if (count($rows) < 2) {
            return new ImportReport(0, 0, 0, ['El archivo debe tener encabezados y al menos un aprendiz.']);
        }

        $headerMap = $this->headerMap($rows[0]);
        $missing = $this->missingFields($headerMap);

        if ($missing !== []) {
            return new ImportReport(0, 0, 0, [
                'Faltan columnas requeridas: ' . implode(', ', $missing) . '. Para ingreso por documento agrega una columna Documento o Numero de Documento.',
            ]);
        }

        $learners = [];
        $errors = [];
        $skipped = 0;

        foreach (array_slice($rows, 1) as $index => $row) {
            $line = $index + 2;
            $learner = $this->learnerFromRow($row, $headerMap);

            if ($learner === null) {
                $skipped++;
                $errors[] = "Fila {$line}: no tiene documento.";
                continue;
            }

            $learners[] = $learner;
        }

        $result = $this->learnerRepository->upsertMany($learners);

        return new ImportReport($result['created'], $result['updated'], $skipped, $errors);
    }

    private function readerFor(string $extension): ?SpreadsheetReaderInterface
    {
        foreach ($this->readers as $reader) {
            if (in_array($extension, $reader->supportedExtensions(), true)) {
                return $reader;
            }
        }

        return null;
    }

    /**
     * @param array<string, mixed> $file
     */
    private function moveUpload(array $file, string $extension): string
    {
        if (! is_dir($this->uploadDirectory) && ! mkdir($this->uploadDirectory, 0775, true) && ! is_dir($this->uploadDirectory)) {
            throw new RuntimeException('No se pudo crear la carpeta de cargas.');
        }

        $target = $this->uploadDirectory . DIRECTORY_SEPARATOR . uniqid('aprendices_', true) . '.' . $extension;
        $tmpName = (string) ($file['tmp_name'] ?? '');

        if (! is_uploaded_file($tmpName) && ! is_file($tmpName)) {
            throw new RuntimeException('No se encontro el archivo temporal de carga.');
        }

        if (! move_uploaded_file($tmpName, $target)) {
            if (! rename($tmpName, $target)) {
                throw new RuntimeException('No se pudo guardar el archivo cargado.');
            }
        }

        return $target;
    }

    /**
     * @param array<int, string> $headers
     * @return array<string, int>
     */
    private function headerMap(array $headers): array
    {
        $map = [];

        foreach ($headers as $index => $header) {
            $normalized = $this->normalizeHeader($header);

            foreach (self::HEADER_ALIASES as $field => $aliases) {
                $normalizedAliases = array_map(fn (string $alias): string => $this->normalizeHeader($alias), $aliases);

                if (in_array($normalized, $normalizedAliases, true)) {
                    $map[$field] = $index;
                }
            }
        }

        return $map;
    }

    /**
     * @param array<string, int> $headerMap
     * @return list<string>
     */
    private function missingFields(array $headerMap): array
    {
        return array_values(array_filter(
            self::REQUIRED_FIELDS,
            static fn (string $field): bool => ! array_key_exists($field, $headerMap)
        ));
    }

    /**
     * @param array<int, string> $row
     * @param array<string, int> $headerMap
     */
    private function learnerFromRow(array $row, array $headerMap): ?Learner
    {
        $value = fn (string $field): string => trim((string) ($row[$headerMap[$field]] ?? ''));
        $document = preg_replace('/\D+/', '', $value('document')) ?? '';

        if ($document === '') {
            return null;
        }

        return new Learner(
            $document,
            $value('first_name'),
            $value('last_name'),
            $value('status'),
            $this->formatDate($value('birth_date')),
            $value('phone'),
            $value('email'),
            $value('address'),
            $value('eps'),
            $value('population_type'),
            $value('vulnerability_type'),
            $value('disability')
        );
    }

    private function formatDate(string $value): string
    {
        if (is_numeric($value) && (float) $value > 20000) {
            $timestamp = ((int) $value - 25569) * 86400;

            return gmdate('Y-m-d', $timestamp);
        }

        return $value;
    }

    private function normalizeHeader(string $header): string
    {
        $header = mb_strtolower(trim($header), 'UTF-8');
        $header = strtr($header, [
            'á' => 'a',
            'é' => 'e',
            'í' => 'i',
            'ó' => 'o',
            'ú' => 'u',
            'ñ' => 'n',
        ]);

        return preg_replace('/\s+/', ' ', $header) ?? $header;
    }
}
