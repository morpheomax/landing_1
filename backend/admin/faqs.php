<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/_layout.php';

require_admin();
$editing = null;

if (isset($_GET['delete'])) {
    db()->prepare('DELETE FROM faqs WHERE id=?')->execute([(int) $_GET['delete']]);
    set_flash('FAQ eliminada.');
    redirect('faqs.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $data = [post_value('question'), post_value('answer'), (int) post_value('sort_order'), checkbox_value('is_active')];
    if ((int) ($_POST['id'] ?? 0) > 0) {
        $data[] = (int) $_POST['id'];
        db()->prepare('UPDATE faqs SET question=?, answer=?, sort_order=?, is_active=? WHERE id=?')->execute($data);
    } else {
        db()->prepare('INSERT INTO faqs (question, answer, sort_order, is_active) VALUES (?, ?, ?, ?)')->execute($data);
    }
    set_flash('FAQ guardada.');
    redirect('faqs.php');
}

if (isset($_GET['edit'])) {
    $stmt = db()->prepare('SELECT * FROM faqs WHERE id=?');
    $stmt->execute([(int) $_GET['edit']]);
    $editing = $stmt->fetch();
}

$items = db()->query('SELECT * FROM faqs ORDER BY sort_order ASC, id ASC')->fetchAll();
admin_header('FAQs');
flash_message();
?>
<form method="post" class="panel">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= e($editing['id'] ?? '') ?>">
    <p><label>Pregunta</label><input name="question" value="<?= e($editing['question'] ?? '') ?>" required></p>
    <p><label>Respuesta</label><textarea name="answer" required><?= e($editing['answer'] ?? '') ?></textarea></p>
    <p><label>Orden</label><input type="number" name="sort_order" value="<?= e((string) ($editing['sort_order'] ?? 0)) ?>"></p>
    <p><label><input type="checkbox" name="is_active" <?= !$editing || !empty($editing['is_active']) ? 'checked' : '' ?>> Activa</label></p>
    <button type="submit">Guardar</button> <a class="button secondary" href="faqs.php">Limpiar</a>
</form>
<section class="panel" style="margin-top:18px">
    <table><thead><tr><th>Pregunta</th><th>Activa</th><th>Acciones</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?><tr><td><?= e($item['question']) ?></td><td><?= $item['is_active'] ? 'Sí' : 'No' ?></td><td class="actions"><a href="?edit=<?= $item['id'] ?>">Editar</a><a class="danger button" href="?delete=<?= $item['id'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a></td></tr><?php endforeach; ?>
    </tbody></table>
</section>
<?php admin_footer(); ?>
