<?php
declare(strict_types=1);

use App\Domain\Lesson;
use App\Domain\Project;
use App\Support\Html;

/** @var list<Lesson> $lessons */
/** @var list<Project> $projects */
/** @var string $activeLessonId */
?>
<section class="portal-band">
    <div>
        <p class="lesson-kicker">Plataforma de aprendizaje</p>
        <h1>Aprender logica de programacion con PHP</h1>
        <p>Los aprendices ingresan con su documento, desarrollan actividades y consultan su avance. El instructor importa aprendices y revisa el rendimiento general.</p>
    </div>
    <div class="portal-actions">
        <a class="primary-link" href="<?= Html::route('aprendiz'); ?>">Ingresar como aprendiz</a>
        <a class="secondary-link" href="<?= Html::route('instructor'); ?>">Dashboard instructor</a>
    </div>
</section>

<div class="app-shell" data-lesson-count="<?= count($lessons); ?>">
    <?= $this->partial('partials/sidebar', [
        'lessons' => $lessons,
        'activeLessonId' => $activeLessonId,
    ]); ?>

    <main class="main-column">
        <section class="main-panel" aria-label="Contenido de la leccion">
            <?php foreach ($lessons as $lesson): ?>
                <?= $this->partial('partials/lesson', [
                    'lesson' => $lesson,
                    'activeLessonId' => $activeLessonId,
                ]); ?>
            <?php endforeach; ?>
        </section>

        <section class="practice-panel" aria-label="Laboratorio de practica">
            <div class="practice-grid">
                <div>
                    <h2>Laboratorio de condiciones y bucles</h2>
                    <div class="trainer">
                        <div class="trainer-controls">
                            <div class="field">
                                <label for="ageInput">Edad</label>
                                <input id="ageInput" type="number" value="18" min="0" max="120">
                            </div>
                            <div class="field">
                                <label for="tableInput">Tabla</label>
                                <input id="tableInput" type="number" value="5" min="1" max="20">
                            </div>
                            <div class="field">
                                <label for="limitInput">Hasta</label>
                                <input id="limitInput" type="number" value="5" min="1" max="12">
                            </div>
                        </div>
                        <button class="primary-btn" type="button" id="runTrainer">Ejecutar logica</button>
                        <div class="console" id="consoleOutput" aria-live="polite"></div>
                    </div>
                    <p class="footer-note">Este laboratorio simula la salida que construirias con if y for en PHP. Cambia los datos y observa como cambia el resultado.</p>
                </div>

                <div>
                    <h2>Proyectos cortos</h2>
                    <div class="project-list">
                        <?php foreach ($projects as $project): ?>
                            <?= $this->partial('partials/project-card', ['project' => $project]); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
