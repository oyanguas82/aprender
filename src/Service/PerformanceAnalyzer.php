<?php
declare(strict_types=1);

namespace App\Service;

use App\Domain\ActivityResult;
use App\Domain\Learner;
use App\Domain\Lesson;
use App\Repository\ActivityResultRepositoryInterface;
use App\Repository\LearnerRepositoryInterface;
use App\Repository\LearningRepositoryInterface;

final readonly class PerformanceAnalyzer
{
    public function __construct(
        private LearningRepositoryInterface $learningRepository,
        private LearnerRepositoryInterface $learnerRepository,
        private ActivityResultRepositoryInterface $resultRepository
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function learnerDashboard(string $document): array
    {
        $learner = $this->learnerRepository->findByDocument($document);
        $lessons = $this->learningRepository->lessons();
        $results = $this->resultRepository->byDocument($document);
        $latest = $this->latestByLesson($results);
        $lessonRows = [];

        foreach ($lessons as $lesson) {
            $result = $latest[$lesson->id()] ?? null;
            $lessonRows[] = [
                'lesson' => $lesson,
                'result' => $result,
                'status' => $result === null ? 'Pendiente' : ($result->isCorrect() ? 'Aprobada' : 'Por reforzar'),
            ];
        }

        return [
            'learner' => $learner,
            'summary' => $this->summary($lessons, $results),
            'lessonRows' => $lessonRows,
            'attempts' => array_reverse($results),
            'analysis' => $this->analysis($lessons, $latest),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function instructorDashboard(): array
    {
        $learners = $this->learnerRepository->all();
        $lessons = $this->learningRepository->lessons();
        $rows = [];
        $totalProgress = 0;
        $totalAverage = 0;

        foreach ($learners as $learner) {
            $results = $this->resultRepository->byDocument($learner->document());
            $summary = $this->summary($lessons, $results);
            $latest = $this->latestByLesson($results);
            $rows[] = [
                'learner' => $learner,
                'summary' => $summary,
                'analysis' => $this->analysis($lessons, $latest),
            ];
            $totalProgress += $summary['progress'];
            $totalAverage += $summary['average'];
        }

        $count = count($learners);

        return [
            'learners' => $learners,
            'rows' => $rows,
            'kpis' => [
                'learner_count' => $count,
                'activity_count' => count($lessons),
                'average_progress' => $count === 0 ? 0 : (int) round($totalProgress / $count),
                'average_score' => $count === 0 ? 0 : (int) round($totalAverage / $count),
            ],
            'lessonAnalysis' => $this->lessonAnalysis($learners, $lessons),
        ];
    }

    /**
     * @param list<Lesson> $lessons
     * @param list<ActivityResult> $results
     * @return array<string, int>
     */
    private function summary(array $lessons, array $results): array
    {
        $latest = $this->latestByLesson($results);
        $completed = count($latest);
        $correct = count(array_filter($latest, static fn (ActivityResult $result): bool => $result->isCorrect()));
        $total = count($lessons);

        return [
            'completed' => $completed,
            'correct' => $correct,
            'attempts' => count($results),
            'total' => $total,
            'progress' => $total === 0 ? 0 : (int) round(($completed / $total) * 100),
            'average' => $total === 0 ? 0 : (int) round(($correct / $total) * 100),
        ];
    }

    /**
     * @param list<ActivityResult> $results
     * @return array<string, ActivityResult>
     */
    private function latestByLesson(array $results): array
    {
        $latest = [];

        foreach ($results as $result) {
            $latest[$result->lessonId()] = $result;
        }

        return $latest;
    }

    /**
     * @param list<Lesson> $lessons
     * @param array<string, ActivityResult> $latest
     * @return array<string, mixed>
     */
    private function analysis(array $lessons, array $latest): array
    {
        $pending = [];
        $reinforce = [];

        foreach ($lessons as $lesson) {
            $result = $latest[$lesson->id()] ?? null;

            if ($result === null) {
                $pending[] = $lesson->title();
                continue;
            }

            if (! $result->isCorrect()) {
                $reinforce[] = $lesson->title();
            }
        }

        $recommendation = 'Mantener el ritmo y completar la ruta.';

        if ($pending !== []) {
            $recommendation = 'Priorizar actividades pendientes: ' . implode(', ', array_slice($pending, 0, 3)) . '.';
        }

        if ($reinforce !== []) {
            $recommendation = 'Reforzar conceptos con errores: ' . implode(', ', array_slice($reinforce, 0, 3)) . '.';
        }

        return [
            'pending' => $pending,
            'reinforce' => $reinforce,
            'recommendation' => $recommendation,
        ];
    }

    /**
     * @param list<Learner> $learners
     * @param list<Lesson> $lessons
     * @return list<array<string, mixed>>
     */
    private function lessonAnalysis(array $learners, array $lessons): array
    {
        $rows = [];

        foreach ($lessons as $lesson) {
            $completed = 0;
            $correct = 0;

            foreach ($learners as $learner) {
                $latest = $this->latestByLesson($this->resultRepository->byDocument($learner->document()));
                $result = $latest[$lesson->id()] ?? null;

                if ($result !== null) {
                    $completed++;
                }

                if ($result !== null && $result->isCorrect()) {
                    $correct++;
                }
            }

            $rows[] = [
                'lesson' => $lesson,
                'completed' => $completed,
                'correct' => $correct,
                'rate' => $completed === 0 ? 0 : (int) round(($correct / $completed) * 100),
            ];
        }

        return $rows;
    }
}
