<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\Redirect;
use App\Core\Session;
use App\Core\View;
use App\Repository\LearnerRepositoryInterface;

final readonly class LearnerAuthController
{
    public function __construct(
        private LearnerRepositoryInterface $learnerRepository,
        private Session $session,
        private View $view
    ) {
    }

    public function showLogin(): string
    {
        if ($this->session->learnerDocument() !== null) {
            Redirect::to('aprendiz/dashboard');
        }

        return $this->view->render('learner/login', [
            'pageTitle' => 'Ingreso de aprendices',
        ]);
    }

    public function login(): never
    {
        $document = preg_replace('/\D+/', '', (string) ($_POST['document'] ?? '')) ?? '';

        if ($document === '') {
            $this->session->flash('error', 'Digita tu numero de documento.');
            Redirect::to('aprendiz');
        }

        $learner = $this->learnerRepository->findByDocument($document);

        if ($learner === null) {
            $this->session->flash('error', 'No encontramos un aprendiz activo con ese documento. Verifica el numero o pide al instructor que importe tus datos.');
            Redirect::to('aprendiz');
        }

        $this->session->put('learner_document', $learner->document());
        $this->session->flash('success', 'Bienvenido, ' . $learner->firstName() . '.');

        Redirect::to('aprendiz/dashboard');
    }

    public function logout(): never
    {
        $this->session->forget('learner_document');
        $this->session->flash('success', 'Sesion de aprendiz cerrada.');

        Redirect::to('/');
    }
}
