<?php
declare(strict_types=1);

use App\Domain\Project;
use App\Support\Html;

/** @var Project $project */
?>
<article class="project-card">
    <div class="project-head">
        <h3><?= Html::escape($project->title()); ?></h3>
        <span class="level-pill"><?= Html::escape($project->level()); ?></span>
    </div>
    <ol>
        <?php foreach ($project->steps() as $step): ?>
            <li><?= Html::escape($step); ?></li>
        <?php endforeach; ?>
    </ol>
</article>
