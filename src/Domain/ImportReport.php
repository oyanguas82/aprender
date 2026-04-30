<?php
declare(strict_types=1);

namespace App\Domain;

final readonly class ImportReport
{
    /**
     * @param list<string> $errors
     */
    public function __construct(
        private int $created,
        private int $updated,
        private int $skipped,
        private array $errors
    ) {
    }

    public function created(): int
    {
        return $this->created;
    }

    public function updated(): int
    {
        return $this->updated;
    }

    public function skipped(): int
    {
        return $this->skipped;
    }

    /**
     * @return list<string>
     */
    public function errors(): array
    {
        return $this->errors;
    }

    public function hasErrors(): bool
    {
        return $this->errors !== [];
    }
}
