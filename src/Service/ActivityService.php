<?php
declare(strict_types=1);

namespace App\Service;

use App\Domain\ActivityResult;
use App\Domain\Lesson;
use App\Repository\ActivityResultRepositoryInterface;
use App\Repository\LearningRepositoryInterface;

final readonly class ActivityService
{
    public function __construct(
        private LearningRepositoryInterface $learningRepository,
        private ActivityResultRepositoryInterface $resultRepository
    ) {
    }

    public function submitAnswer(string $document, string $lessonId, string $answer): ActivityResult
    {
        $lesson = $this->findLesson($lessonId);
        $expected = $lesson?->challenge()->answer() ?? '';
        $correct = $this->normalize($answer) === $this->normalize($expected);

        $result = new ActivityResult(
            uniqid('result_', true),
            preg_replace('/\D+/', '', $document) ?? '',
            $lessonId,
            $lesson?->title() ?? $lessonId,
            trim($answer),
            $expected,
            $correct,
            $correct ? 100 : 0,
            date('c')
        );

        $this->resultRepository->save($result);

        return $result;
    }

    private function findLesson(string $lessonId): ?Lesson
    {
        foreach ($this->learningRepository->lessons() as $lesson) {
            if ($lesson->id() === $lessonId) {
                return $lesson;
            }
        }

        return null;
    }

    private function normalize(string $value): string
    {
        return mb_strtolower((string) preg_replace('/\s+/', ' ', trim($value)), 'UTF-8');
    }
}
