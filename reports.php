<?php
require_once __DIR__ . '/includes/bootstrap.php';
$auth->requireLogin();
$db = Database::getInstance();
$currentUser = $auth->getCurrentUser();

// Generate report data
$inventory_summary = $db->fetchAll("SELECT * FROM v_inventory_summary LIMIT 100");

$stock_movements_summary = $db->fetchAll("
    SELECT movement_type, COUNT(*) as count, SUM(quantity) as total_quantity
    FROM stock_movements
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
    GROUP BY movement_type
");

$warehouse_occupancy = $db->fetchAll("
    SELECT w.name as warehouse_name, w.total_capacity,
           COALESCE(SUM(b.current_volume), 0) as used_capacity,
           ROUND((COALESCE(SUM(b.current_volume), 0) / w.total_capacity) * 100, 2) as occupancy_percentage
    FROM warehouses w
    LEFT JOIN zones z ON w.id = z.warehouse_id
    LEFT JOIN aisles a ON z.id = a.zone_id
    LEFT JOIN racks r ON a.id = r.aisle_id
    LEFT JOIN bins b ON r.id = b.rack_id
    WHERE w.is_active = 1
    GROUP BY w.id
");

$pageTitle = 'Reports';
include VIEWS_PATH . '/reports.view.php';
