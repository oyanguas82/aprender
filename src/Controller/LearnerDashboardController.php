<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\Redirect;
use App\Core\Session;
use App\Core\View;
use App\Service\PerformanceAnalyzer;

final readonly class LearnerDashboardController
{
    public function __construct(
        private Session $session,
        private View $view,
        private PerformanceAnalyzer $performanceAnalyzer
    ) {
    }

    public function show(): string
    {
        $document = $this->session->learnerDocument();

        if ($document === null) {
            $this->session->flash('error', 'Ingresa con tu documento para ver tus actividades.');
            Redirect::to('aprendiz');
        }

        $dashboard = $this->performanceAnalyzer->learnerDashboard($document);

        return $this->view->render('learner/dashboard', [
            'pageTitle' => 'Dashboard del aprendiz',
            'dashboard' => $dashboard,
        ]);
    }
}
