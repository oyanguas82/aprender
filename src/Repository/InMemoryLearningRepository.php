<?php
declare(strict_types=1);

namespace App\Repository;

use App\Domain\Challenge;
use App\Domain\Lesson;
use App\Domain\Project;

final class InMemoryLearningRepository implements LearningRepositoryInterface
{
    /** @var list<Lesson>|null */
    private ?array $lessons = null;

    /** @var list<Project>|null */
    private ?array $projects = null;

    /**
     * @param array{lessons?: list<array<string, mixed>>, projects?: list<array<string, mixed>>} $data
     */
    public function __construct(private readonly array $data)
    {
    }

    public function lessons(): array
    {
        if ($this->lessons === null) {
            $this->lessons = array_map(
                fn (array $lesson): Lesson => $this->createLesson($lesson),
                $this->data['lessons'] ?? []
            );
        }

        return $this->lessons;
    }

    public function projects(): array
    {
        if ($this->projects === null) {
            $this->projects = array_map(
                fn (array $project): Project => $this->createProject($project),
                $this->data['projects'] ?? []
            );
        }

        return $this->projects;
    }

    public function activeLessonId(): string
    {
        $firstLesson = $this->lessons()[0] ?? null;

        return $firstLesson?->id() ?? '';
    }

    /**
     * @param array<string, mixed> $lesson
     */
    private function createLesson(array $lesson): Lesson
    {
        $challenge = $lesson['challenge'] ?? [];

        return new Lesson(
            (string) ($lesson['id'] ?? ''),
            (string) ($lesson['number'] ?? ''),
            (string) ($lesson['title'] ?? ''),
            (string) ($lesson['tag'] ?? ''),
            (string) ($lesson['goal'] ?? ''),
            (string) ($lesson['summary'] ?? ''),
            $this->stringList($lesson['concepts'] ?? []),
            (string) ($lesson['code'] ?? ''),
            new Challenge(
                (string) ($challenge['question'] ?? ''),
                (string) ($challenge['answer'] ?? ''),
                (string) ($challenge['hint'] ?? '')
            )
        );
    }

    /**
     * @param array<string, mixed> $project
     */
    private function createProject(array $project): Project
    {
        return new Project(
            (string) ($project['title'] ?? ''),
            (string) ($project['level'] ?? ''),
            $this->stringList($project['steps'] ?? [])
        );
    }

    /**
     * @param mixed $items
     * @return list<string>
     */
    private function stringList(mixed $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        return array_values(array_map('strval', $items));
    }
}
