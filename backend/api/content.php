<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

try {
    $site = db()->query('SELECT * FROM site_settings WHERE id = 1')->fetch() ?: [];
    $contact = db()->query('SELECT * FROM contact_settings WHERE id = 1')->fetch() ?: [];
    $plans = active_items('pricing_plans');

    foreach ($plans as &$plan) {
        $stmt = db()->prepare('SELECT feature FROM pricing_features WHERE pricing_plan_id = ? ORDER BY sort_order ASC, id ASC');
        $stmt->execute([(int) $plan['id']]);
        $plan['features'] = array_column($stmt->fetchAll(), 'feature');
    }
    unset($plan);

    json_response([
        'ok' => true,
        'site' => $site,
        'contact' => $contact,
        'stats' => active_items('stats'),
        'services' => active_items('services'),
        'upcomingTours' => active_items('upcoming_tours'),
        'completedTours' => active_items('completed_tours'),
        'pricingPlans' => $plans,
        'faqs' => active_items('faqs'),
    ]);
} catch (Throwable $e) {
    json_response([
        'ok' => false,
        'message' => 'No fue posible cargar el contenido.',
    ], 500);
}
