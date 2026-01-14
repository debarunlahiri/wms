<?php
require_once __DIR__ . '/includes/bootstrap.php';
$auth->requireLogin();
$db = Database::getInstance();
$currentUser = $auth->getCurrentUser();

$cycle_counts = $db->fetchAll("
    SELECT cc.*, w.name as warehouse_name, u.full_name as assigned_to_name,
           COUNT(ci.id) as total_items,
           SUM(CASE WHEN ci.status = 'counted' THEN 1 ELSE 0 END) as counted_items
    FROM cycle_counts cc
    JOIN warehouses w ON cc.warehouse_id = w.id
    LEFT JOIN users u ON cc.assigned_to = u.id
    LEFT JOIN count_items ci ON cc.id = ci.cycle_count_id
    GROUP BY cc.id
    ORDER BY cc.created_at DESC
");

$pageTitle = 'Cycle Counting';
include VIEWS_PATH . '/cycle-counting.view.php';
