<?php
declare(strict_types=1);

namespace App\Repository;

use App\Domain\ActivityResult;

interface ActivityResultRepositoryInterface
{
    public function save(ActivityResult $result): void;

    /**
     * @return list<ActivityResult>
     */
    public function byDocument(string $document): array;

    /**
     * @return list<ActivityResult>
     */
    public function all(): array;
}
