<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/_layout.php';

require_admin();

$counts = [
    'Próximos tours' => (int) db()->query('SELECT COUNT(*) FROM upcoming_tours')->fetchColumn(),
    'Tours realizados' => (int) db()->query('SELECT COUNT(*) FROM completed_tours')->fetchColumn(),
    'Tarifas' => (int) db()->query('SELECT COUNT(*) FROM pricing_plans')->fetchColumn(),
    'Mensajes' => (int) db()->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn(),
];

admin_header('Dashboard');
flash_message();
?>
<div class="grid cards">
    <?php foreach ($counts as $label => $count): ?>
        <div class="panel"><strong style="font-size:32px"><?= $count ?></strong><div class="muted"><?= e($label) ?></div></div>
    <?php endforeach; ?>
</div>
<section class="panel" style="margin-top:18px">
    <h2>API pública</h2>
    <p class="muted">El frontend puede leer el contenido desde <code>/backend/api/content.php</code> y enviar formularios a <code>/backend/api/contact.php</code>.</p>
</section>
<?php admin_footer(); ?>
