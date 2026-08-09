<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/_layout.php';

require_admin();
$editing = null;
$featuresText = '';

if (isset($_GET['delete'])) {
    db()->prepare('DELETE FROM pricing_plans WHERE id=?')->execute([(int) $_GET['delete']]);
    set_flash('Plan eliminado.');
    redirect('pricing.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    $data = [post_value('slug'), post_value('name'), post_value('price'), post_value('unit'), post_value('description'), checkbox_value('is_featured'), (int) post_value('sort_order'), checkbox_value('is_active')];

    if ($id > 0) {
        $data[] = $id;
        db()->prepare('UPDATE pricing_plans SET slug=?, name=?, price=?, unit=?, description=?, is_featured=?, sort_order=?, is_active=? WHERE id=?')->execute($data);
        db()->prepare('DELETE FROM pricing_features WHERE pricing_plan_id=?')->execute([$id]);
        $planId = $id;
    } else {
        db()->prepare('INSERT INTO pricing_plans (slug, name, price, unit, description, is_featured, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')->execute($data);
        $planId = (int) db()->lastInsertId();
    }

    $features = array_filter(array_map('trim', preg_split('/\R/', post_value('features')) ?: []));
    $stmt = db()->prepare('INSERT INTO pricing_features (pricing_plan_id, feature, sort_order) VALUES (?, ?, ?)');
    foreach ($features as $index => $feature) {
        $stmt->execute([$planId, $feature, $index + 1]);
    }

    set_flash('Plan guardado.');
    redirect('pricing.php');
}

if (isset($_GET['edit'])) {
    $stmt = db()->prepare('SELECT * FROM pricing_plans WHERE id=?');
    $stmt->execute([(int) $_GET['edit']]);
    $editing = $stmt->fetch();
    if ($editing) {
        $stmt = db()->prepare('SELECT feature FROM pricing_features WHERE pricing_plan_id=? ORDER BY sort_order ASC, id ASC');
        $stmt->execute([(int) $editing['id']]);
        $featuresText = implode("\n", array_column($stmt->fetchAll(), 'feature'));
    }
}

$items = db()->query('SELECT * FROM pricing_plans ORDER BY sort_order ASC, id ASC')->fetchAll();
admin_header('Tarifas');
flash_message();
?>
<form method="post" class="panel">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= e($editing['id'] ?? '') ?>">
    <h2><?= $editing ? 'Editar plan' : 'Nuevo plan' ?></h2>
    <div class="row">
        <p><label>Slug</label><input name="slug" value="<?= e($editing['slug'] ?? '') ?>" required></p>
        <p><label>Nombre</label><input name="name" value="<?= e($editing['name'] ?? '') ?>" required></p>
        <p><label>Precio</label><input name="price" value="<?= e($editing['price'] ?? '') ?>" required></p>
        <p><label>Unidad</label><input name="unit" value="<?= e($editing['unit'] ?? '') ?>" required></p>
        <p><label>Orden</label><input type="number" name="sort_order" value="<?= e((string) ($editing['sort_order'] ?? 0)) ?>"></p>
    </div>
    <p><label>Descripción</label><textarea name="description" required><?= e($editing['description'] ?? '') ?></textarea></p>
    <p><label>Incluye (un item por línea)</label><textarea name="features" required><?= e($featuresText) ?></textarea></p>
    <p><label><input type="checkbox" name="is_featured" <?= !empty($editing['is_featured']) ? 'checked' : '' ?>> Destacado</label></p>
    <p><label><input type="checkbox" name="is_active" <?= !$editing || !empty($editing['is_active']) ? 'checked' : '' ?>> Activo</label></p>
    <button type="submit">Guardar</button> <a class="button secondary" href="pricing.php">Limpiar</a>
</form>
<section class="panel" style="margin-top:18px">
    <table><thead><tr><th>Plan</th><th>Precio</th><th>Destacado</th><th>Acciones</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?><tr><td><?= e($item['name']) ?></td><td><?= e($item['price']) ?></td><td><?= $item['is_featured'] ? 'Sí' : 'No' ?></td><td class="actions"><a href="?edit=<?= $item['id'] ?>">Editar</a><a class="danger button" href="?delete=<?= $item['id'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a></td></tr><?php endforeach; ?>
    </tbody></table>
</section>
<?php admin_footer(); ?>
