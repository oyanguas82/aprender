<?php
declare(strict_types=1);

use App\Support\Html;
?>
<main class="auth-shell">
    <section class="auth-panel">
        <p class="lesson-kicker">Acceso del instructor</p>
        <h1>Panel de seguimiento</h1>
        <form class="auth-form" method="post" action="<?= Html::route('instructor/login'); ?>">
            <label for="pin">Clave de instructor</label>
            <input id="pin" name="pin" type="password" autocomplete="current-password" required>
            <button class="primary-btn" type="submit">Entrar al dashboard</button>
        </form>
        <p class="footer-note">Clave inicial local: 1234. Puedes cambiarla con la variable de entorno INSTRUCTOR_PIN.</p>
    </section>
</main>
