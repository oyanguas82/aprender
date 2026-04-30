<?php
declare(strict_types=1);

namespace App\Repository;

use App\Domain\Learner;

final readonly class JsonLearnerRepository implements LearnerRepositoryInterface
{
    public function __construct(private JsonDataStore $dataStore)
    {
    }

    public function findByDocument(string $document): ?Learner
    {
        $document = $this->normalizeDocument($document);
        $data = $this->dataStore->read();
        $learner = $data['learners'][$document] ?? null;

        return is_array($learner) ? Learner::fromArray($learner) : null;
    }

    public function all(): array
    {
        $data = $this->dataStore->read();
        $learners = is_array($data['learners'] ?? null) ? $data['learners'] : [];

        $items = array_map(
            static fn (array $learner): Learner => Learner::fromArray($learner),
            array_values($learners)
        );

        usort($items, static fn (Learner $a, Learner $b): int => strcmp($a->fullName(), $b->fullName()));

        return $items;
    }

    public function upsertMany(array $learners): array
    {
        $created = 0;
        $updated = 0;

        $this->dataStore->update(function (array $data) use ($learners, &$created, &$updated): array {
            $data['learners'] = is_array($data['learners'] ?? null) ? $data['learners'] : [];

            foreach ($learners as $learner) {
                if (! $learner instanceof Learner) {
                    continue;
                }

                $document = $this->normalizeDocument($learner->document());

                if ($document === '') {
                    continue;
                }

                if (isset($data['learners'][$document])) {
                    $updated++;
                } else {
                    $created++;
                }

                $record = $learner->toArray();
                $record['document'] = $document;
                $record['updated_at'] = date('c');

                $data['learners'][$document] = $record;
            }

            $data['imports'][] = [
                'created' => $created,
                'updated' => $updated,
                'imported_at' => date('c'),
            ];

            return $data;
        });

        return [
            'created' => $created,
            'updated' => $updated,
        ];
    }

    private function normalizeDocument(string $document): string
    {
        return preg_replace('/\D+/', '', $document) ?? '';
    }
}
