<?php
declare(strict_types=1);

namespace App\Repository;

use App\Domain\Learner;
use PDO;

final readonly class MySqlLearnerRepository implements LearnerRepositoryInterface
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findByDocument(string $document): ?Learner
    {
        $statement = $this->pdo->prepare('SELECT * FROM learners WHERE document = :document LIMIT 1');
        $statement->execute(['document' => $this->normalizeDocument($document)]);
        $row = $statement->fetch();

        return is_array($row) ? $this->mapRow($row) : null;
    }

    public function all(): array
    {
        $statement = $this->pdo->query('SELECT * FROM learners ORDER BY last_name, first_name');
        $rows = $statement->fetchAll();

        return array_map(fn (array $row): Learner => $this->mapRow($row), $rows);
    }

    public function upsertMany(array $learners): array
    {
        $created = 0;
        $updated = 0;
        $now = date('Y-m-d H:i:s');

        $exists = $this->pdo->prepare('SELECT COUNT(*) FROM learners WHERE document = :document');
        $upsert = $this->pdo->prepare(
            'INSERT INTO learners (
                document, first_name, last_name, status, birth_date, phone, email, address,
                eps, population_type, vulnerability_type, disability, extra_data, created_at, updated_at
            ) VALUES (
                :document, :first_name, :last_name, :status, :birth_date, :phone, :email, :address,
                :eps, :population_type, :vulnerability_type, :disability, :extra_data, :created_at, :updated_at
            ) ON DUPLICATE KEY UPDATE
                first_name = VALUES(first_name),
                last_name = VALUES(last_name),
                status = VALUES(status),
                birth_date = VALUES(birth_date),
                phone = VALUES(phone),
                email = VALUES(email),
                address = VALUES(address),
                eps = VALUES(eps),
                population_type = VALUES(population_type),
                vulnerability_type = VALUES(vulnerability_type),
                disability = VALUES(disability),
                extra_data = VALUES(extra_data),
                updated_at = VALUES(updated_at)'
        );

        $this->pdo->beginTransaction();

        try {
            foreach ($learners as $learner) {
                if (! $learner instanceof Learner) {
                    continue;
                }

                $record = $learner->toArray();
                $record['document'] = $this->normalizeDocument($learner->document());

                if ($record['document'] === '') {
                    continue;
                }

                $exists->execute(['document' => $record['document']]);

                if ((int) $exists->fetchColumn() > 0) {
                    $updated++;
                } else {
                    $created++;
                }

                $upsert->execute([
                    'document' => $record['document'],
                    'first_name' => $record['first_name'],
                    'last_name' => $record['last_name'],
                    'status' => $record['status'],
                    'birth_date' => $record['birth_date'],
                    'phone' => $record['phone'],
                    'email' => $record['email'],
                    'address' => $record['address'],
                    'eps' => $record['eps'],
                    'population_type' => $record['population_type'],
                    'vulnerability_type' => $record['vulnerability_type'],
                    'disability' => $record['disability'],
                    'extra_data' => json_encode($record['extra_data'], JSON_UNESCAPED_UNICODE),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $this->pdo->prepare(
                'INSERT INTO learner_imports (created_count, updated_count, imported_at)
                 VALUES (:created_count, :updated_count, :imported_at)'
            )->execute([
                'created_count' => $created,
                'updated_count' => $updated,
                'imported_at' => date('c'),
            ]);

            $this->pdo->commit();
        } catch (\Throwable $exception) {
            $this->pdo->rollBack();

            throw $exception;
        }

        return [
            'created' => $created,
            'updated' => $updated,
        ];
    }

    /**
     * @param array<string, mixed> $row
     */
    private function mapRow(array $row): Learner
    {
        $extraData = json_decode((string) ($row['extra_data'] ?? '[]'), true);

        return Learner::fromArray([
            'document' => $row['document'] ?? '',
            'first_name' => $row['first_name'] ?? '',
            'last_name' => $row['last_name'] ?? '',
            'status' => $row['status'] ?? '',
            'birth_date' => $row['birth_date'] ?? '',
            'phone' => $row['phone'] ?? '',
            'email' => $row['email'] ?? '',
            'address' => $row['address'] ?? '',
            'eps' => $row['eps'] ?? '',
            'population_type' => $row['population_type'] ?? '',
            'vulnerability_type' => $row['vulnerability_type'] ?? '',
            'disability' => $row['disability'] ?? '',
            'extra_data' => is_array($extraData) ? $extraData : [],
        ]);
    }

    private function normalizeDocument(string $document): string
    {
        return preg_replace('/\D+/', '', $document) ?? '';
    }
}
