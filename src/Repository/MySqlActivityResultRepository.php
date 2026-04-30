<?php
declare(strict_types=1);

namespace App\Repository;

use App\Domain\ActivityResult;
use PDO;

final readonly class MySqlActivityResultRepository implements ActivityResultRepositoryInterface
{
    public function __construct(private PDO $pdo)
    {
    }

    public function save(ActivityResult $result): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO activity_results (
                id, document, lesson_id, lesson_title, answer, expected_answer,
                correct, score, submitted_at, created_at
            ) VALUES (
                :id, :document, :lesson_id, :lesson_title, :answer, :expected_answer,
                :correct, :score, :submitted_at, :created_at
            )'
        );

        $record = $result->toArray();
        $statement->execute([
            'id' => $record['id'],
            'document' => $record['document'],
            'lesson_id' => $record['lesson_id'],
            'lesson_title' => $record['lesson_title'],
            'answer' => $record['answer'],
            'expected_answer' => $record['expected_answer'],
            'correct' => $record['correct'] ? 1 : 0,
            'score' => $record['score'],
            'submitted_at' => $record['submitted_at'],
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function byDocument(string $document): array
    {
        $statement = $this->pdo->prepare(
            'SELECT * FROM activity_results WHERE document = :document ORDER BY created_at ASC'
        );
        $statement->execute(['document' => $this->normalizeDocument($document)]);

        return array_map(fn (array $row): ActivityResult => $this->mapRow($row), $statement->fetchAll());
    }

    public function all(): array
    {
        $statement = $this->pdo->query('SELECT * FROM activity_results ORDER BY created_at ASC');

        return array_map(fn (array $row): ActivityResult => $this->mapRow($row), $statement->fetchAll());
    }

    /**
     * @param array<string, mixed> $row
     */
    private function mapRow(array $row): ActivityResult
    {
        return ActivityResult::fromArray([
            'id' => $row['id'] ?? '',
            'document' => $row['document'] ?? '',
            'lesson_id' => $row['lesson_id'] ?? '',
            'lesson_title' => $row['lesson_title'] ?? '',
            'answer' => $row['answer'] ?? '',
            'expected_answer' => $row['expected_answer'] ?? '',
            'correct' => (bool) ($row['correct'] ?? false),
            'score' => $row['score'] ?? 0,
            'submitted_at' => $row['submitted_at'] ?? '',
        ]);
    }

    private function normalizeDocument(string $document): string
    {
        return preg_replace('/\D+/', '', $document) ?? '';
    }
}
