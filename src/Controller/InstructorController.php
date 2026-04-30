<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\Redirect;
use App\Core\Session;
use App\Core\View;
use App\Service\LearnerImportService;
use App\Service\PerformanceAnalyzer;
use RuntimeException;

final readonly class InstructorController
{
    public function __construct(
        private Session $session,
        private View $view,
        private PerformanceAnalyzer $performanceAnalyzer,
        private LearnerImportService $learnerImportService,
        private string $instructorPin
    ) {
    }

    public function showLogin(): string
    {
        if ($this->session->isInstructor()) {
            Redirect::to('instructor/dashboard');
        }

        return $this->view->render('instructor/login', [
            'pageTitle' => 'Ingreso del instructor',
        ]);
    }

    public function login(): never
    {
        $pin = trim((string) ($_POST['pin'] ?? ''));

        if ($pin !== $this->instructorPin) {
            $this->session->flash('error', 'Clave de instructor incorrecta.');
            Redirect::to('instructor');
        }

        $this->session->put('instructor_logged', true);
        $this->session->flash('success', 'Sesion de instructor iniciada.');

        Redirect::to('instructor/dashboard');
    }

    public function logout(): never
    {
        $this->session->forget('instructor_logged');
        $this->session->flash('success', 'Sesion de instructor cerrada.');

        Redirect::to('/');
    }

    public function dashboard(): string
    {
        $this->ensureInstructor();

        return $this->view->render('instructor/dashboard', [
            'pageTitle' => 'Dashboard del instructor',
            'dashboard' => $this->performanceAnalyzer->instructorDashboard(),
        ]);
    }

    public function import(): never
    {
        $this->ensureInstructor();

        try {
            $report = $this->learnerImportService->import($_FILES['learners_file'] ?? []);

            if ($report->hasErrors()) {
                $this->session->flash('error', implode(' ', $report->errors()));
            }

            $this->session->flash(
                'success',
                "Importacion finalizada. Nuevos: {$report->created()}, actualizados: {$report->updated()}, omitidos: {$report->skipped()}."
            );
        } catch (RuntimeException $exception) {
            $this->session->flash('error', $exception->getMessage());
        }

        Redirect::to('instructor/dashboard');
    }

    private function ensureInstructor(): void
    {
        if (! $this->session->isInstructor()) {
            $this->session->flash('error', 'Ingresa como instructor para acceder a este modulo.');
            Redirect::to('instructor');
        }
    }
}
