<?php
declare(strict_types=1);

function admin_header(string $title): void
{
    $admin = current_admin();
    ?>
    <!doctype html>
    <html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($title) ?> · Admin Cielo Austral</title>
        <style>
            :root { color-scheme: dark; --bg:#080a12; --panel:#12172a; --line:#27304d; --text:#eef1f8; --muted:#9ca3b8; --gold:#f2c879; --cyan:#2ed9c3; }
            * { box-sizing: border-box; }
            body { margin:0; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; background:var(--bg); color:var(--text); }
            a { color: var(--gold); text-decoration: none; }
            header { border-bottom:1px solid var(--line); background:#0b0f1d; }
            .wrap { width:min(1120px, calc(100% - 32px)); margin:0 auto; }
            .top { display:flex; align-items:center; justify-content:space-between; gap:16px; padding:18px 0; }
            .brand { font-weight:700; }
            nav { display:flex; flex-wrap:wrap; gap:12px; font-size:14px; }
            main { padding:28px 0 52px; }
            .grid { display:grid; gap:16px; }
            .cards { grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); }
            .panel { background:var(--panel); border:1px solid var(--line); border-radius:16px; padding:20px; }
            .row { display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:14px; }
            label { display:block; margin:0 0 6px; color:var(--muted); font-size:13px; }
            input, textarea, select { width:100%; border:1px solid var(--line); border-radius:10px; background:#080b15; color:var(--text); padding:10px 12px; font:inherit; }
            textarea { min-height:92px; resize:vertical; }
            button, .button { display:inline-block; border:0; border-radius:999px; background:var(--gold); color:#080a12; padding:10px 16px; font-weight:700; cursor:pointer; }
            .button.secondary { background:#222b47; color:var(--text); }
            table { width:100%; border-collapse:collapse; font-size:14px; }
            th, td { border-bottom:1px solid var(--line); padding:10px; text-align:left; vertical-align:top; }
            th { color:var(--muted); font-weight:600; }
            .actions { display:flex; flex-wrap:wrap; gap:8px; }
            .muted { color:var(--muted); }
            .notice { margin-bottom:16px; border:1px solid #34553f; background:#102416; color:#bdf5c8; border-radius:12px; padding:12px; }
            .danger { background:#ff6b6b; color:#160808; }
        </style>
    </head>
    <body>
        <header>
            <div class="wrap top">
                <div>
                    <div class="brand">Cielo Austral Admin</div>
                    <?php if ($admin): ?><div class="muted"><?= e($admin['email']) ?></div><?php endif; ?>
                </div>
                <?php if ($admin): ?>
                    <nav>
                        <a href="index.php">Dashboard</a>
                        <a href="settings.php">Ajustes</a>
                        <a href="tours.php">Próximos tours</a>
                        <a href="completed-tours.php">Tours realizados</a>
                        <a href="pricing.php">Tarifas</a>
                        <a href="faqs.php">FAQs</a>
                        <a href="messages.php">Mensajes</a>
                        <a href="logout.php">Salir</a>
                    </nav>
                <?php endif; ?>
            </div>
        </header>
        <main class="wrap">
            <h1><?= e($title) ?></h1>
    <?php
}

function admin_footer(): void
{
    ?>
        </main>
    </body>
    </html>
    <?php
}

function flash_message(): void
{
    start_admin_session();
    if (!empty($_SESSION['flash'])) {
        echo '<div class="notice">' . e($_SESSION['flash']) . '</div>';
        unset($_SESSION['flash']);
    }
}

function set_flash(string $message): void
{
    start_admin_session();
    $_SESSION['flash'] = $message;
}
