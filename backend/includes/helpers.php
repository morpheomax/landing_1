<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function post_value(string $key, string $default = ''): string
{
    return trim((string) ($_POST[$key] ?? $default));
}

function checkbox_value(string $key): int
{
    return isset($_POST[$key]) ? 1 : 0;
}

function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function active_items(string $table): array
{
    $allowed = ['stats', 'services', 'upcoming_tours', 'completed_tours', 'pricing_plans', 'faqs'];
    if (!in_array($table, $allowed, true)) {
        return [];
    }

    return db()
        ->query("SELECT * FROM {$table} WHERE is_active = 1 ORDER BY sort_order ASC, id ASC")
        ->fetchAll();
}
