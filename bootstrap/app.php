<?php
declare(strict_types=1);

use App\Controller\HomeController;
use App\Core\Container;
use App\Core\View;
use App\Repository\InMemoryLearningRepository;
use App\Repository\LearningRepositoryInterface;

require __DIR__ . '/autoload.php';

$container = new Container();

$container->set(View::class, static fn (): View => new View(__DIR__ . '/../views'));

$container->set(
    LearningRepositoryInterface::class,
    static function (): LearningRepositoryInterface {
        $learningData = require __DIR__ . '/../config/learning.php';

        return new InMemoryLearningRepository($learningData);
    }
);

$container->set(
    HomeController::class,
    static fn (Container $container): HomeController => new HomeController(
        $container->get(LearningRepositoryInterface::class),
        $container->get(View::class)
    )
);

return $container;
