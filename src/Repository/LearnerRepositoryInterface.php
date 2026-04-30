<?php
declare(strict_types=1);

namespace App\Repository;

use App\Domain\Learner;

interface LearnerRepositoryInterface
{
    public function findByDocument(string $document): ?Learner;

    /**
     * @return list<Learner>
     */
    public function all(): array;

    /**
     * @param list<Learner> $learners
     * @return array{created: int, updated: int}
     */
    public function upsertMany(array $learners): array;
}
