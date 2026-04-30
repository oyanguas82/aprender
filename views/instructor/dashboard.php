<?php
declare(strict_types=1);

use App\Domain\Learner;
use App\Domain\Lesson;
use App\Support\Html;

/** @var array<string, mixed> $dashboard */

$kpis = $dashboard['kpis'];
$rows = $dashboard['rows'];
$lessonAnalysis = $dashboard['lessonAnalysis'];
?>
<main class="dashboard-shell">
    <section class="dashboard-head">
        <div>
            <p class="lesson-kicker">Dashboard del instructor</p>
            <h1>Seguimiento de aprendices</h1>
            <p>Importacion, avance, promedio y recomendaciones por aprendiz.</p>
        </div>
        <form method="post" action="<?= Html::route('instructor/logout'); ?>">
            <button class="ghost-btn" type="submit">Cerrar sesion</button>
        </form>
    </section>

    <section class="import-panel">
        <div>
            <h2>Importar aprendices</h2>
            <p>El archivo debe incluir Documento y los encabezados: Nombre, Apellidos, Estado, Fecha de Nacimiento, Celular, Correo Electronico, Direccion de Residencia, EPS, Tipo de Poblacion, Tipo de Vulnerabilidad y Discapacidad.</p>
        </div>
        <form class="import-form" method="post" action="<?= Html::route('instructor/importar'); ?>" enctype="multipart/form-data">
            <input name="learners_file" type="file" accept=".xlsx,.csv" required>
            <button class="primary-btn" type="submit">Importar archivo</button>
        </form>
    </section>

    <section class="kpi-grid">
        <article class="kpi-card">
            <span>Aprendices</span>
            <strong><?= Html::escape($kpis['learner_count']); ?></strong>
        </article>
        <article class="kpi-card">
            <span>Actividades</span>
            <strong><?= Html::escape($kpis['activity_count']); ?></strong>
        </article>
        <article class="kpi-card">
            <span>Avance grupo</span>
            <strong><?= Html::escape($kpis['average_progress']); ?>%</strong>
        </article>
        <article class="kpi-card">
            <span>Promedio grupo</span>
            <strong><?= Html::escape($kpis['average_score']); ?>%</strong>
        </article>
    </section>

    <section class="history-panel">
        <h2>Rendimiento por aprendiz</h2>
        <?php if ($rows === []): ?>
            <p class="footer-note">Importa aprendices para empezar el seguimiento.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Documento</th>
                            <th>Aprendiz</th>
                            <th>Estado</th>
                            <th>Avance</th>
                            <th>Promedio</th>
                            <th>Intentos</th>
                            <th>Analisis</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                            <?php
                            /** @var Learner $learner */
                            $learner = $row['learner'];
                            $summary = $row['summary'];
                            $analysis = $row['analysis'];
                            ?>
                            <tr>
                                <td><?= Html::escape($learner->document()); ?></td>
                                <td><?= Html::escape($learner->fullName()); ?></td>
                                <td><?= Html::escape($learner->status()); ?></td>
                                <td><?= Html::escape($summary['progress']); ?>%</td>
                                <td><?= Html::escape($summary['average']); ?>%</td>
                                <td><?= Html::escape($summary['attempts']); ?></td>
                                <td><?= Html::escape($analysis['recommendation']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="history-panel">
        <h2>Analisis por actividad</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Actividad</th>
                        <th>Respuestas</th>
                        <th>Correctas</th>
                        <th>Tasa de acierto</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lessonAnalysis as $item): ?>
                        <?php /** @var Lesson $lesson */ $lesson = $item['lesson']; ?>
                        <tr>
                            <td><?= Html::escape($lesson->title()); ?></td>
                            <td><?= Html::escape($item['completed']); ?></td>
                            <td><?= Html::escape($item['correct']); ?></td>
                            <td><?= Html::escape($item['rate']); ?>%</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
