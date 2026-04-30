<?php
declare(strict_types=1);

namespace App\Domain;

final readonly class Challenge
{
    public function __construct(
        private string $question,
        private string $answer,
        private string $hint
    ) {
    }

    public function question(): string
    {
        return $this->question;
    }

    public function answer(): string
    {
        return $this->answer;
    }

    public function hint(): string
    {
        return $this->hint;
    }
}
