<?php
declare(strict_types=1);

namespace App\Domain;

final readonly class ActivityResult
{
    public function __construct(
        private string $id,
        private string $document,
        private string $lessonId,
        private string $lessonTitle,
        private string $answer,
        private string $expectedAnswer,
        private bool $correct,
        private int $score,
        private string $submittedAt
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['id'] ?? ''),
            (string) ($data['document'] ?? ''),
            (string) ($data['lesson_id'] ?? ''),
            (string) ($data['lesson_title'] ?? ''),
            (string) ($data['answer'] ?? ''),
            (string) ($data['expected_answer'] ?? ''),
            (bool) ($data['correct'] ?? false),
            (int) ($data['score'] ?? 0),
            (string) ($data['submitted_at'] ?? '')
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'document' => $this->document,
            'lesson_id' => $this->lessonId,
            'lesson_title' => $this->lessonTitle,
            'answer' => $this->answer,
            'expected_answer' => $this->expectedAnswer,
            'correct' => $this->correct,
            'score' => $this->score,
            'submitted_at' => $this->submittedAt,
        ];
    }

    public function document(): string
    {
        return $this->document;
    }

    public function lessonId(): string
    {
        return $this->lessonId;
    }

    public function lessonTitle(): string
    {
        return $this->lessonTitle;
    }

    public function answer(): string
    {
        return $this->answer;
    }

    public function expectedAnswer(): string
    {
        return $this->expectedAnswer;
    }

    public function isCorrect(): bool
    {
        return $this->correct;
    }

    public function score(): int
    {
        return $this->score;
    }

    public function submittedAt(): string
    {
        return $this->submittedAt;
    }
}
