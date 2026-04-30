<?php
declare(strict_types=1);

use App\Domain\Lesson;
use App\Support\Html;

/** @var Lesson $lesson */
/** @var string $activeLessonId */

$challenge = $lesson->challenge();
?>
<article class="lesson-panel<?= $lesson->id() === $activeLessonId ? ' is-active' : ''; ?>" id="lesson-<?= Html::escape($lesson->id()); ?>" data-lesson="<?= Html::escape($lesson->id()); ?>">
    <div class="lesson-top">
        <div>
            <p class="lesson-kicker">Leccion <?= Html::escape($lesson->number()); ?> - <?= Html::escape($lesson->tag()); ?></p>
            <h2><?= Html::escape($lesson->title()); ?></h2>
            <p class="lesson-goal"><?= Html::escape($lesson->goal()); ?></p>
        </div>

        <div class="logic-visual" role="img" aria-label="Flujo visual de pensamiento logico">
            <div class="flow-line">
                <div class="flow-node">1</div>
                <div class="flow-text">Entrada</div>
            </div>
            <div class="flow-line">
                <div class="flow-node">2</div>
                <div class="flow-text">Proceso</div>
            </div>
            <div class="flow-line">
                <div class="flow-node">3</div>
                <div class="flow-text">Salida</div>
            </div>
        </div>
    </div>

    <div class="lesson-body">
        <div class="content-stack">
            <section>
                <h3 class="section-title">Idea central</h3>
                <p class="summary"><?= Html::escape($lesson->summary()); ?></p>
            </section>

            <section>
                <h3 class="section-title">Claves para entenderlo</h3>
                <ul class="concept-list">
                    <?php foreach ($lesson->concepts() as $concept): ?>
                        <li>
                            <span class="check-mark">OK</span>
                            <span><?= Html::escape($concept); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section>
                <h3 class="section-title">Ejemplo en PHP</h3>
                <div class="code-window">
                    <div class="code-bar">
                        <span>index.php</span>
                        <span class="code-dots" aria-hidden="true"><span></span><span></span><span></span></span>
                    </div>
                    <pre><code><?= Html::escape($lesson->code()); ?></code></pre>
                </div>
            </section>
        </div>

        <aside class="side-stack" aria-label="Practica de la leccion">
            <section class="quiz-card" data-quiz="<?= Html::escape($lesson->id()); ?>" data-answer="<?= Html::escape($challenge->answer()); ?>">
                <h3>Reto rapido</h3>
                <p class="quiz-question"><?= Html::escape($challenge->question()); ?></p>
                <div class="answer-row">
                    <input type="text" aria-label="Respuesta del reto" placeholder="Escribe la salida">
                    <button class="primary-btn check-answer" type="button">Comprobar</button>
                </div>
                <p class="feedback" aria-live="polite"></p>
                <p class="hint"><?= Html::escape($challenge->hint()); ?></p>
            </section>

            <section class="mini-card">
                <h3>Habito mental</h3>
                <p>Antes de programar, escribe entradas, proceso y salida. Si eso esta claro, el codigo aparece con menos friccion.</p>
            </section>

            <button class="ghost-btn mark-done" type="button" data-mark="<?= Html::escape($lesson->id()); ?>">Marcar leccion completa</button>
        </aside>
    </div>
</article>
