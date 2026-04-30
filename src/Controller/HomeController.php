<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Repository\LearningRepositoryInterface;

final readonly class HomeController
{
    public function __construct(
        private LearningRepositoryInterface $learningRepository,
        private View $view
    ) {
    }

    public function index(): string
    {
        return $this->view->render('home', [
            'pageTitle' => 'Aprender logica de programacion con PHP',
            'lessons' => $this->learningRepository->lessons(),
            'projects' => $this->learningRepository->projects(),
            'activeLessonId' => $this->learningRepository->activeLessonId(),
        ]);
    }
}
