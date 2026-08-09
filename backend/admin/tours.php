<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/_layout.php';

require_admin();
$editing = null;

if (isset($_GET['delete'])) {
    db()->prepare('DELETE FROM upcoming_tours WHERE id=?')->execute([(int) $_GET['delete']]);
    set_flash('Tour eliminado.');
    redirect('tours.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $data = [post_value('slug'), post_value('name'), post_value('tour_date'), post_value('location'), post_value('coordinates'), (int) post_value('available_spots'), (int) post_value('total_spots'), post_value('price_from'), checkbox_value('is_featured'), (int) post_value('sort_order'), checkbox_value('is_active')];
    if ((int) ($_POST['id'] ?? 0) > 0) {
        $data[] = (int) $_POST['id'];
        db()->prepare('UPDATE upcoming_tours SET slug=?, name=?, tour_date=?, location=?, coordinates=?, available_spots=?, total_spots=?, price_from=?, is_featured=?, sort_order=?, is_active=? WHERE id=?')->execute($data);
    } else {
        db()->prepare('INSERT INTO upcoming_tours (slug, name, tour_date, location, coordinates, available_spots, total_spots, price_from, is_featured, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')->execute($data);
    }
    set_flash('Tour guardado.');
    redirect('tours.php');
}

if (isset($_GET['edit'])) {
    $stmt = db()->prepare('SELECT * FROM upcoming_tours WHERE id=?');
    $stmt->execute([(int) $_GET['edit']]);
    $editing = $stmt->fetch();
}

$items = db()->query('SELECT * FROM upcoming_tours ORDER BY sort_order ASC, id ASC')->fetchAll();
admin_header('Próximos tours');
flash_message();
?>
<form method="post" class="panel">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= e($editing['id'] ?? '') ?>">
    <h2><?= $editing ? 'Editar tour' : 'Nuevo tour' ?></h2>
    <div class="row">
        <p><label>Slug</label><input name="slug" value="<?= e($editing['slug'] ?? '') ?>" required></p>
        <p><label>Nombre</label><input name="name" value="<?= e($editing['name'] ?? '') ?>" required></p>
        <p><label>Fecha</label><input name="tour_date" value="<?= e($editing['tour_date'] ?? '') ?>" required></p>
        <p><label>Lugar</label><input name="location" value="<?= e($editing['location'] ?? '') ?>" required></p>
        <p><label>Coordenadas</label><input name="coordinates" value="<?= e($editing['coordinates'] ?? '') ?>" required></p>
        <p><label>Cupos disponibles</label><input type="number" name="available_spots" value="<?= e((string) ($editing['available_spots'] ?? 0)) ?>" required></p>
        <p><label>Cupos totales</label><input type="number" name="total_spots" value="<?= e((string) ($editing['total_spots'] ?? 0)) ?>" required></p>
        <p><label>Precio desde</label><input name="price_from" value="<?= e($editing['price_from'] ?? '') ?>" required></p>
        <p><label>Orden</label><input type="number" name="sort_order" value="<?= e((string) ($editing['sort_order'] ?? 0)) ?>"></p>
    </div>
    <p><label><input type="checkbox" name="is_featured" <?= !empty($editing['is_featured']) ? 'checked' : '' ?>> Destacado</label></p>
    <p><label><input type="checkbox" name="is_active" <?= !$editing || !empty($editing['is_active']) ? 'checked' : '' ?>> Activo</label></p>
    <button type="submit">Guardar</button> <a class="button secondary" href="tours.php">Limpiar</a>
</form>
<section class="panel" style="margin-top:18px">
    <table><thead><tr><th>Nombre</th><th>Fecha</th><th>Cupos</th><th>Acciones</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?><tr><td><?= e($item['name']) ?></td><td><?= e($item['tour_date']) ?></td><td><?= e($item['available_spots']) ?>/<?= e($item['total_spots']) ?></td><td class="actions"><a href="?edit=<?= $item['id'] ?>">Editar</a><a class="danger button" href="?delete=<?= $item['id'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a></td></tr><?php endforeach; ?>
    </tbody></table>
</section>
<?php admin_footer(); ?>
