<?php
declare(strict_types=1);

use App\Domain\ActivityResult;
use App\Domain\Learner;
use App\Domain\Lesson;
use App\Support\Html;

/** @var array<string, mixed> $dashboard */

/** @var Learner|null $learner */
$learner = $dashboard['learner'];
$summary = $dashboard['summary'];
$lessonRows = $dashboard['lessonRows'];
$attempts = $dashboard['attempts'];
$analysis = $dashboard['analysis'];
?>
<main class="dashboard-shell">
    <?php if (! $learner instanceof Learner): ?>
        <section class="empty-state">
            <h1>No encontramos tu registro</h1>
            <p>Vuelve a ingresar o pide al instructor que importe tus datos.</p>
            <a class="primary-link" href="<?= Html::route('aprendiz'); ?>">Volver al ingreso</a>
        </section>
    <?php else: ?>
        <section class="dashboard-head">
            <div>
                <p class="lesson-kicker">Dashboard del aprendiz</p>
                <h1><?= Html::escape($learner->fullName()); ?></h1>
                <p>Documento <?= Html::escape($learner->document()); ?> · Estado <?= Html::escape($learner->status()); ?></p>
            </div>
            <form method="post" action="<?= Html::route('aprendiz/logout'); ?>">
                <button class="ghost-btn" type="submit">Cerrar sesion</button>
            </form>
        </section>

        <section class="kpi-grid">
            <article class="kpi-card">
                <span>Avance</span>
                <strong><?= Html::escape($summary['progress']); ?>%</strong>
            </article>
            <article class="kpi-card">
                <span>Promedio</span>
                <strong><?= Html::escape($summary['average']); ?>%</strong>
            </article>
            <article class="kpi-card">
                <span>Actividades</span>
                <strong><?= Html::escape($summary['completed']); ?>/<?= Html::escape($summary['total']); ?></strong>
            </article>
            <article class="kpi-card">
                <span>Intentos</span>
                <strong><?= Html::escape($summary['attempts']); ?></strong>
            </article>
        </section>

        <section class="analysis-panel">
            <h2>Analisis de resultados</h2>
            <p><?= Html::escape($analysis['recommendation']); ?></p>
        </section>

        <section class="activity-grid">
            <?php foreach ($lessonRows as $row): ?>
                <?php
                /** @var Lesson $lesson */
                $lesson = $row['lesson'];
                /** @var ActivityResult|null $result */
                $result = $row['result'];
                ?>
                <article class="activity-card">
                    <div class="activity-card-head">
                        <div>
                            <span class="lesson-number"><?= Html::escape($lesson->number()); ?></span>
                            <h2><?= Html::escape($lesson->title()); ?></h2>
                        </div>
                        <span class="status-pill <?= $result instanceof ActivityResult && $result->isCorrect() ? 'ok' : 'pending'; ?>">
                            <?= Html::escape($row['status']); ?>
                        </span>
                    </div>

                    <p><?= Html::escape($lesson->challenge()->question()); ?></p>
                    <p class="hint"><?= Html::escape($lesson->challenge()->hint()); ?></p>

                    <?php if ($result instanceof ActivityResult): ?>
                        <div class="result-strip">
                            <span>Ultimo puntaje: <?= Html::escape($result->score()); ?></span>
                            <span><?= Html::escape($result->submittedAt()); ?></span>
                        </div>
                    <?php endif; ?>

                    <form class="answer-form" method="post" action="<?= Html::route('actividad/responder'); ?>">
                        <input type="hidden" name="lesson_id" value="<?= Html::escape($lesson->id()); ?>">
                        <input name="answer" type="text" placeholder="Escribe la salida esperada" required>
                        <button class="primary-btn" type="submit">Enviar</button>
                    </form>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="history-panel">
            <h2>Historial de intentos</h2>
            <?php if ($attempts === []): ?>
                <p class="footer-note">Aun no tienes intentos registrados.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Actividad</th>
                                <th>Respuesta</th>
                                <th>Resultado</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attempts as $attempt): ?>
                                <?php /** @var ActivityResult $attempt */ ?>
                                <tr>
                                    <td><?= Html::escape($attempt->lessonTitle()); ?></td>
                                    <td><?= Html::escape($attempt->answer()); ?></td>
                                    <td><?= $attempt->isCorrect() ? 'Correcta' : 'Por corregir'; ?></td>
                                    <td><?= Html::escape($attempt->submittedAt()); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>
