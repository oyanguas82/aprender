<?php
declare(strict_types=1);

use App\Domain\Lesson;
use App\Support\Html;

/** @var list<Lesson> $lessons */
/** @var string $activeLessonId */
?>
<aside class="sidebar" aria-label="Ruta de aprendizaje">
    <div class="brand">
        <div class="brand-mark">PHP</div>
        <h1>Logica de programacion</h1>
        <p>Aprende a pensar problemas con variables, condiciones, bucles, funciones y arrays.</p>
    </div>

    <div class="progress-block">
        <div class="progress-row">
            <strong>Avance</strong>
            <span id="progressText">0 de <?= count($lessons); ?></span>
        </div>
        <div class="progress-track" aria-hidden="true">
            <div class="progress-fill" id="progressFill"></div>
        </div>
    </div>

    <nav class="lesson-nav" aria-label="Lecciones">
        <?php foreach ($lessons as $lesson): ?>
            <button class="lesson-tab<?= $lesson->id() === $activeLessonId ? ' is-active' : ''; ?>" type="button" data-lesson-target="<?= Html::escape($lesson->id()); ?>">
                <span class="lesson-number"><?= Html::escape($lesson->number()); ?></span>
                <span>
                    <strong><?= Html::escape($lesson->title()); ?></strong>
                    <span><?= Html::escape($lesson->tag()); ?></span>
                </span>
                <span class="done-dot" aria-hidden="true"></span>
            </button>
        <?php endforeach; ?>
    </nav>
</aside>
