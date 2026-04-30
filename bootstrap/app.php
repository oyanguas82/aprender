<?php
declare(strict_types=1);

use App\Controller\HomeController;
use App\Controller\ActivityController;
use App\Controller\InstructorController;
use App\Controller\LearnerAuthController;
use App\Controller\LearnerDashboardController;
use App\Core\Container;
use App\Core\PdoFactory;
use App\Core\Session;
use App\Core\View;
use App\Repository\ActivityResultRepositoryInterface;
use App\Repository\InMemoryLearningRepository;
use App\Repository\JsonActivityResultRepository;
use App\Repository\JsonDataStore;
use App\Repository\JsonLearnerRepository;
use App\Repository\LearnerRepositoryInterface;
use App\Repository\LearningRepositoryInterface;
use App\Repository\MySqlActivityResultRepository;
use App\Repository\MySqlLearnerRepository;
use App\Service\ActivityService;
use App\Service\CsvSpreadsheetReader;
use App\Service\LearnerImportService;
use App\Service\PerformanceAnalyzer;
use App\Service\XlsxSpreadsheetReader;

require __DIR__ . '/autoload.php';

$container = new Container();
$appConfig = require __DIR__ . '/../config/app.php';
$databaseConfig = require __DIR__ . '/../config/database.php';
$useMySql = ($databaseConfig['driver'] ?? 'json') === 'mysql';

$container->set(Session::class, static fn (): Session => new Session());

$container->set(
    View::class,
    static fn (Container $container): View => new View(
        __DIR__ . '/../views',
        $container->get(Session::class)
    )
);

$container->set(
    JsonDataStore::class,
    static fn (): JsonDataStore => new JsonDataStore((string) $appConfig['storage_file'])
);

if ($useMySql) {
    $container->set(
        PDO::class,
        static fn (): PDO => (new PdoFactory($databaseConfig))->create()
    );
}

$container->set(
    LearningRepositoryInterface::class,
    static function (): LearningRepositoryInterface {
        $learningData = require __DIR__ . '/../config/learning.php';

        return new InMemoryLearningRepository($learningData);
    }
);

$container->set(
    LearnerRepositoryInterface::class,
    static fn (Container $container): LearnerRepositoryInterface => $useMySql
        ? new MySqlLearnerRepository($container->get(PDO::class))
        : new JsonLearnerRepository($container->get(JsonDataStore::class))
);

$container->set(
    ActivityResultRepositoryInterface::class,
    static fn (Container $container): ActivityResultRepositoryInterface => $useMySql
        ? new MySqlActivityResultRepository($container->get(PDO::class))
        : new JsonActivityResultRepository($container->get(JsonDataStore::class))
);

$container->set(
    ActivityService::class,
    static fn (Container $container): ActivityService => new ActivityService(
        $container->get(LearningRepositoryInterface::class),
        $container->get(ActivityResultRepositoryInterface::class)
    )
);

$container->set(
    PerformanceAnalyzer::class,
    static fn (Container $container): PerformanceAnalyzer => new PerformanceAnalyzer(
        $container->get(LearningRepositoryInterface::class),
        $container->get(LearnerRepositoryInterface::class),
        $container->get(ActivityResultRepositoryInterface::class)
    )
);

$container->set(
    LearnerImportService::class,
    static fn (Container $container): LearnerImportService => new LearnerImportService(
        $container->get(LearnerRepositoryInterface::class),
        [new XlsxSpreadsheetReader(), new CsvSpreadsheetReader()],
        (string) $appConfig['upload_directory']
    )
);

$container->set(
    HomeController::class,
    static fn (Container $container): HomeController => new HomeController(
        $container->get(LearningRepositoryInterface::class),
        $container->get(View::class)
    )
);

$container->set(
    LearnerAuthController::class,
    static fn (Container $container): LearnerAuthController => new LearnerAuthController(
        $container->get(LearnerRepositoryInterface::class),
        $container->get(Session::class),
        $container->get(View::class)
    )
);

$container->set(
    LearnerDashboardController::class,
    static fn (Container $container): LearnerDashboardController => new LearnerDashboardController(
        $container->get(Session::class),
        $container->get(View::class),
        $container->get(PerformanceAnalyzer::class)
    )
);

$container->set(
    ActivityController::class,
    static fn (Container $container): ActivityController => new ActivityController(
        $container->get(Session::class),
        $container->get(ActivityService::class)
    )
);

$container->set(
    InstructorController::class,
    static fn (Container $container): InstructorController => new InstructorController(
        $container->get(Session::class),
        $container->get(View::class),
        $container->get(PerformanceAnalyzer::class),
        $container->get(LearnerImportService::class),
        (string) $appConfig['instructor_pin']
    )
);

return $container;
