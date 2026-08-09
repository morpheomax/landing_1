<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/_layout.php';

require_admin();

if (isset($_GET['read'])) {
    db()->prepare('UPDATE contact_messages SET is_read=1 WHERE id=?')->execute([(int) $_GET['read']]);
    redirect('messages.php');
}

if (isset($_GET['delete'])) {
    db()->prepare('DELETE FROM contact_messages WHERE id=?')->execute([(int) $_GET['delete']]);
    set_flash('Mensaje eliminado.');
    redirect('messages.php');
}

$items = db()->query('SELECT * FROM contact_messages ORDER BY created_at DESC, id DESC')->fetchAll();
admin_header('Mensajes recibidos');
flash_message();
?>
<section class="panel">
    <table>
        <thead><tr><th>Fecha</th><th>Contacto</th><th>Mensaje</th><th>Estado</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?= e($item['created_at']) ?></td>
                <td><strong><?= e($item['name']) ?></strong><br><a href="mailto:<?= e($item['email']) ?>"><?= e($item['email']) ?></a></td>
                <td><?= nl2br(e($item['message'])) ?></td>
                <td><?= $item['is_read'] ? 'Leído' : 'Nuevo' ?></td>
                <td class="actions"><a href="?read=<?= $item['id'] ?>">Marcar leído</a><a class="danger button" href="?delete=<?= $item['id'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php admin_footer(); ?>
