<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/_layout.php';

require_admin();
$editing = null;

if (isset($_GET['delete'])) {
    db()->prepare('DELETE FROM completed_tours WHERE id=?')->execute([(int) $_GET['delete']]);
    set_flash('Tour realizado eliminado.');
    redirect('completed-tours.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $data = [post_value('slug'), post_value('name'), post_value('tour_date'), post_value('location'), (int) post_value('participants'), post_value('summary'), post_value('image_path'), (int) post_value('sort_order'), checkbox_value('is_active')];
    if ((int) ($_POST['id'] ?? 0) > 0) {
        $data[] = (int) $_POST['id'];
        db()->prepare('UPDATE completed_tours SET slug=?, name=?, tour_date=?, location=?, participants=?, summary=?, image_path=?, sort_order=?, is_active=? WHERE id=?')->execute($data);
    } else {
        db()->prepare('INSERT INTO completed_tours (slug, name, tour_date, location, participants, summary, image_path, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)')->execute($data);
    }
    set_flash('Tour realizado guardado.');
    redirect('completed-tours.php');
}

if (isset($_GET['edit'])) {
    $stmt = db()->prepare('SELECT * FROM completed_tours WHERE id=?');
    $stmt->execute([(int) $_GET['edit']]);
    $editing = $stmt->fetch();
}

$items = db()->query('SELECT * FROM completed_tours ORDER BY sort_order ASC, id ASC')->fetchAll();
admin_header('Tours realizados');
flash_message();
?>
<form method="post" class="panel">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= e($editing['id'] ?? '') ?>">
    <h2><?= $editing ? 'Editar registro' : 'Nuevo registro' ?></h2>
    <div class="row">
        <p><label>Slug</label><input name="slug" value="<?= e($editing['slug'] ?? '') ?>" required></p>
        <p><label>Nombre</label><input name="name" value="<?= e($editing['name'] ?? '') ?>" required></p>
        <p><label>Fecha</label><input name="tour_date" value="<?= e($editing['tour_date'] ?? '') ?>" required></p>
        <p><label>Lugar</label><input name="location" value="<?= e($editing['location'] ?? '') ?>" required></p>
        <p><label>Participantes</label><input type="number" name="participants" value="<?= e((string) ($editing['participants'] ?? 0)) ?>" required></p>
        <p><label>Imagen pública</label><input name="image_path" value="<?= e($editing['image_path'] ?? '') ?>" placeholder="/uploads/tours/foto.jpg"></p>
        <p><label>Orden</label><input type="number" name="sort_order" value="<?= e((string) ($editing['sort_order'] ?? 0)) ?>"></p>
    </div>
    <p><label>Resumen</label><textarea name="summary" required><?= e($editing['summary'] ?? '') ?></textarea></p>
    <p><label><input type="checkbox" name="is_active" <?= !$editing || !empty($editing['is_active']) ? 'checked' : '' ?>> Activo</label></p>
    <button type="submit">Guardar</button> <a class="button secondary" href="completed-tours.php">Limpiar</a>
</form>
<section class="panel" style="margin-top:18px">
    <table><thead><tr><th>Nombre</th><th>Fecha</th><th>Imagen</th><th>Acciones</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?><tr><td><?= e($item['name']) ?></td><td><?= e($item['tour_date']) ?></td><td><?= e($item['image_path']) ?></td><td class="actions"><a href="?edit=<?= $item['id'] ?>">Editar</a><a class="danger button" href="?delete=<?= $item['id'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a></td></tr><?php endforeach; ?>
    </tbody></table>
</section>
<?php admin_footer(); ?>
