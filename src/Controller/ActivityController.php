<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\Redirect;
use App\Core\Session;
use App\Service\ActivityService;

final readonly class ActivityController
{
    public function __construct(
        private Session $session,
        private ActivityService $activityService
    ) {
    }

    public function submit(): never
    {
        $document = $this->session->learnerDocument();

        if ($document === null) {
            $this->session->flash('error', 'Debes ingresar como aprendiz para guardar resultados.');
            Redirect::to('aprendiz');
        }

        $lessonId = (string) ($_POST['lesson_id'] ?? '');
        $answer = (string) ($_POST['answer'] ?? '');
        $result = $this->activityService->submitAnswer($document, $lessonId, $answer);

        if ($result->isCorrect()) {
            $this->session->flash('success', 'Respuesta correcta. Resultado guardado en tu dashboard.');
        } else {
            $this->session->flash('error', 'Respuesta registrada. Revisa el ejemplo y vuelve a intentarlo.');
        }

        Redirect::to('aprendiz/dashboard');
    }
}
