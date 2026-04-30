<?php
declare(strict_types=1);

use App\Controller\ActivityController;
use App\Controller\HomeController;
use App\Controller\InstructorController;
use App\Controller\LearnerAuthController;
use App\Controller\LearnerDashboardController;
use App\Core\Router;

$router = new Router();

$router->get('/', HomeController::class, 'index');
$router->get('aprendiz', LearnerAuthController::class, 'showLogin');
$router->post('aprendiz/login', LearnerAuthController::class, 'login');
$router->post('aprendiz/logout', LearnerAuthController::class, 'logout');
$router->get('aprendiz/dashboard', LearnerDashboardController::class, 'show');
$router->post('actividad/responder', ActivityController::class, 'submit');

$router->get('instructor', InstructorController::class, 'showLogin');
$router->post('instructor/login', InstructorController::class, 'login');
$router->post('instructor/logout', InstructorController::class, 'logout');
$router->get('instructor/dashboard', InstructorController::class, 'dashboard');
$router->post('instructor/importar', InstructorController::class, 'import');

return $router;
