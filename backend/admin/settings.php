<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/_layout.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    db()->prepare('UPDATE site_settings SET name=?, tagline=?, description=?, url=?, theme_color=?, hero_eyebrow=?, hero_title=?, hero_highlight=?, hero_description=? WHERE id=1')
        ->execute([
            post_value('name'), post_value('tagline'), post_value('description'), post_value('url'), post_value('theme_color'),
            post_value('hero_eyebrow'), post_value('hero_title'), post_value('hero_highlight'), post_value('hero_description'),
        ]);
    db()->prepare('UPDATE contact_settings SET email=?, phone=?, whatsapp=?, address=?, instagram=?, facebook=? WHERE id=1')
        ->execute([
            post_value('email'), post_value('phone'), post_value('whatsapp'), post_value('address'), post_value('instagram'), post_value('facebook'),
        ]);
    set_flash('Ajustes actualizados.');
    redirect('settings.php');
}

$site = db()->query('SELECT * FROM site_settings WHERE id=1')->fetch();
$contact = db()->query('SELECT * FROM contact_settings WHERE id=1')->fetch();

admin_header('Ajustes generales');
flash_message();
?>
<form method="post" class="grid">
    <?= csrf_field() ?>
    <section class="panel">
        <h2>Sitio y hero</h2>
        <div class="row">
            <p><label>Nombre</label><input name="name" value="<?= e($site['name']) ?>" required></p>
            <p><label>Tagline</label><input name="tagline" value="<?= e($site['tagline']) ?>" required></p>
            <p><label>URL</label><input name="url" value="<?= e($site['url']) ?>" required></p>
            <p><label>Color tema</label><input name="theme_color" value="<?= e($site['theme_color']) ?>" required></p>
        </div>
        <p><label>Descripción SEO</label><textarea name="description" required><?= e($site['description']) ?></textarea></p>
        <div class="row">
            <p><label>Hero eyebrow</label><input name="hero_eyebrow" value="<?= e($site['hero_eyebrow']) ?>" required></p>
            <p><label>Hero título</label><input name="hero_title" value="<?= e($site['hero_title']) ?>" required></p>
            <p><label>Hero destacado</label><input name="hero_highlight" value="<?= e($site['hero_highlight']) ?>" required></p>
        </div>
        <p><label>Hero descripción</label><textarea name="hero_description" required><?= e($site['hero_description']) ?></textarea></p>
    </section>
    <section class="panel">
        <h2>Contacto</h2>
        <div class="row">
            <p><label>Email</label><input type="email" name="email" value="<?= e($contact['email']) ?>" required></p>
            <p><label>Teléfono</label><input name="phone" value="<?= e($contact['phone']) ?>" required></p>
            <p><label>WhatsApp solo números</label><input name="whatsapp" value="<?= e($contact['whatsapp']) ?>" required></p>
        </div>
        <p><label>Dirección</label><input name="address" value="<?= e($contact['address']) ?>" required></p>
        <div class="row">
            <p><label>Instagram</label><input name="instagram" value="<?= e($contact['instagram']) ?>"></p>
            <p><label>Facebook</label><input name="facebook" value="<?= e($contact['facebook']) ?>"></p>
        </div>
    </section>
    <p><button type="submit">Guardar ajustes</button></p>
</form>
<?php admin_footer(); ?>
