<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/_layout.php';

start_admin_session();
$error = '';

if (current_admin()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (login_admin(post_value('email'), post_value('password'))) {
        redirect('index.php');
    }
    $error = 'Credenciales inválidas.';
}

admin_header('Ingresar');
?>
<?php if ($error): ?><div class="notice"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="panel" style="max-width:420px">
    <?= csrf_field() ?>
    <p class="muted">Usuario demo: admin@cieloaustral.cl. Cambiar la clave al instalar.</p>
    <p><label>Email</label><input type="email" name="email" required></p>
    <p><label>Contraseña</label><input type="password" name="password" required></p>
    <button type="submit">Entrar</button>
</form>
<?php admin_footer(); ?>
