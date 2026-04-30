<?php
declare(strict_types=1);

use App\Support\Html;

/** @var string $content */
/** @var string $pageTitle */
/** @var list<array{type: string, message: string}> $flashMessages */

$assetPrefix = defined('APP_ASSET_PREFIX') ? APP_ASSET_PREFIX : '';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Html::escape($pageTitle); ?></title>
    <link rel="stylesheet" href="<?= Html::escape($assetPrefix); ?>assets/css/app.css">
    <script src="<?= Html::escape($assetPrefix); ?>assets/js/app.js" defer></script>
</head>
<body>
    <header class="topbar">
        <a class="topbar-brand" href="<?= Html::route('/'); ?>">PHP Logica</a>
        <nav class="topbar-nav" aria-label="Navegacion principal">
            <a href="<?= Html::route('/'); ?>">Inicio</a>
            <a href="<?= Html::route('aprendiz'); ?>">Aprendiz</a>
            <a href="<?= Html::route('instructor'); ?>">Instructor</a>
        </nav>
    </header>

    <?php if ($flashMessages !== []): ?>
        <div class="flash-stack" aria-live="polite">
            <?php foreach ($flashMessages as $message): ?>
                <div class="flash-message <?= Html::escape($message['type']); ?>">
                    <?= Html::escape($message['message']); ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?= $content; ?>
</body>
</html>
