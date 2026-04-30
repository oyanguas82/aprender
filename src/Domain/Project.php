<?php
declare(strict_types=1);

namespace App\Domain;

final readonly class Project
{
    /**
     * @param list<string> $steps
     */
    public function __construct(
        private string $title,
        private string $level,
        private array $steps
    ) {
    }

    public function title(): string
    {
        return $this->title;
    }

    public function level(): string
    {
        return $this->level;
    }

    /**
     * @return list<string>
     */
    public function steps(): array
    {
        return $this->steps;
    }
}
