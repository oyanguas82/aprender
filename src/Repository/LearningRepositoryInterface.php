<?php
declare(strict_types=1);

namespace App\Repository;

use App\Domain\Lesson;
use App\Domain\Project;

interface LearningRepositoryInterface
{
    /**
     * @return list<Lesson>
     */
    public function lessons(): array;

    /**
     * @return list<Project>
     */
    public function projects(): array;

    public function activeLessonId(): string;
}
