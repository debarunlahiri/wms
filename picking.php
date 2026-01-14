<?php
require_once __DIR__ . '/includes/bootstrap.php';
$auth->requireLogin();
$db = Database::getInstance();
$currentUser = $auth->getCurrentUser();

$picking_tasks = $db->fetchAll("
    SELECT pt.*, p.sku, p.name as product_name, b.full_location_code,
           o.order_number, u.full_name as assigned_to_name
    FROM picking_tasks pt
    JOIN products p ON pt.product_id = p.id
    JOIN bins b ON pt.from_bin_id = b.id
    JOIN orders o ON pt.order_id = o.id
    LEFT JOIN users u ON pt.assigned_to = u.id
    WHERE pt.status IN ('pending', 'assigned', 'in_progress')
    ORDER BY pt.sequence_order ASC, pt.created_at ASC
");

$pageTitle = 'Picking Tasks';
include VIEWS_PATH . '/picking.view.php';
