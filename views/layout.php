<?php
declare(strict_types=1);

use App\Support\Html;

/** @var string $content */
/** @var string $pageTitle */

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
    <?= $content; ?>
</body>
</html>
