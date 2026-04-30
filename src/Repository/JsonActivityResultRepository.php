<?php
declare(strict_types=1);

namespace App\Repository;

use App\Domain\ActivityResult;

final readonly class JsonActivityResultRepository implements ActivityResultRepositoryInterface
{
    public function __construct(private JsonDataStore $dataStore)
    {
    }

    public function save(ActivityResult $result): void
    {
        $this->dataStore->update(function (array $data) use ($result): array {
            $data['activity_results'] = is_array($data['activity_results'] ?? null)
                ? $data['activity_results']
                : [];

            $data['activity_results'][] = $result->toArray();

            return $data;
        });
    }

    public function byDocument(string $document): array
    {
        $document = $this->normalizeDocument($document);

        return array_values(array_filter(
            $this->all(),
            static fn (ActivityResult $result): bool => $result->document() === $document
        ));
    }

    public function all(): array
    {
        $data = $this->dataStore->read();
        $results = is_array($data['activity_results'] ?? null) ? $data['activity_results'] : [];

        return array_map(
            static fn (array $result): ActivityResult => ActivityResult::fromArray($result),
            array_values($results)
        );
    }

    private function normalizeDocument(string $document): string
    {
        return preg_replace('/\D+/', '', $document) ?? '';
    }
}
