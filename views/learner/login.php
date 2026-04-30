<?php
declare(strict_types=1);

use App\Support\Html;
?>
<main class="auth-shell">
    <section class="auth-panel">
        <p class="lesson-kicker">Acceso del aprendiz</p>
        <h1>Ingresa con tu documento</h1>
        <form class="auth-form" method="post" action="<?= Html::route('aprendiz/login'); ?>">
            <label for="document">Numero de documento</label>
            <input id="document" name="document" type="text" inputmode="numeric" autocomplete="off" required>
            <button class="primary-btn" type="submit">Entrar a mis actividades</button>
        </form>
    </section>
</main>
