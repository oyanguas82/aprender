<?php
declare(strict_types=1);

namespace App\Domain;

final readonly class Lesson
{
    /**
     * @param list<string> $concepts
     */
    public function __construct(
        private string $id,
        private string $number,
        private string $title,
        private string $tag,
        private string $goal,
        private string $summary,
        private array $concepts,
        private string $code,
        private Challenge $challenge
    ) {
    }

    public function id(): string
    {
        return $this->id;
    }

    public function number(): string
    {
        return $this->number;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function tag(): string
    {
        return $this->tag;
    }

    public function goal(): string
    {
        return $this->goal;
    }

    public function summary(): string
    {
        return $this->summary;
    }

    /**
     * @return list<string>
     */
    public function concepts(): array
    {
        return $this->concepts;
    }

    public function code(): string
    {
        return $this->code;
    }

    public function challenge(): Challenge
    {
        return $this->challenge;
    }
}
