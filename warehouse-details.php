<?php
require_once __DIR__ . '/includes/bootstrap.php';
$auth->requireLogin();

$db = Database::getInstance();
$currentUser = $auth->getCurrentUser();

// Get warehouse ID from URL
$warehouse_id = intval($_GET['id'] ?? 0);

if (!$warehouse_id) {
    $_SESSION['error'] = 'Invalid warehouse ID';
    header('Location: ' . BASE_PATH . '/warehouses.php');
    exit;
}

// Fetch warehouse details
$warehouse = $db->fetchOne("
    SELECT w.*, u.full_name as manager_name
    FROM warehouses w
    LEFT JOIN users u ON w.manager_id = u.id
    WHERE w.id = ?
", [$warehouse_id]);

if (!$warehouse) {
    $_SESSION['error'] = 'Warehouse not found';
    header('Location: ' . BASE_PATH . '/warehouses.php');
    exit;
}

// Fetch warehouse statistics
$stats = [];

// Total zones
$stats['total_zones'] = $db->fetchOne("SELECT COUNT(*) as count FROM zones WHERE warehouse_id = ?", [$warehouse_id])['count'];

// Total bins
$stats['total_bins'] = $db->fetchOne("
    SELECT COUNT(b.id) as count 
    FROM bins b
    JOIN racks r ON b.rack_id = r.id
    JOIN aisles a ON r.aisle_id = a.id
    JOIN zones z ON a.zone_id = z.id
    WHERE z.warehouse_id = ?
", [$warehouse_id])['count'];

// Total inventory items
$stats['total_inventory_items'] = $db->fetchOne("
    SELECT COUNT(*) as count FROM inventory WHERE warehouse_id = ? AND status = 'available'
", [$warehouse_id])['count'];

// Total inventory quantity
$stats['total_inventory_quantity'] = $db->fetchOne("
    SELECT COALESCE(SUM(quantity), 0) as total FROM inventory WHERE warehouse_id = ? AND status = 'available'
", [$warehouse_id])['total'];

// Unique products
$stats['unique_products'] = $db->fetchOne("
    SELECT COUNT(DISTINCT product_id) as count FROM inventory WHERE warehouse_id = ?
", [$warehouse_id])['count'];

// Pending orders
$stats['pending_orders'] = $db->fetchOne("
    SELECT COUNT(*) as count FROM orders WHERE warehouse_id = ? AND status IN ('pending', 'picking')
", [$warehouse_id])['count'];

// Fetch zones with details
$zones = $db->fetchAll("
    SELECT z.*,
           (SELECT COUNT(*) FROM aisles WHERE zone_id = z.id) as aisle_count,
           (SELECT COUNT(b.id) 
            FROM bins b
            JOIN racks r ON b.rack_id = r.id
            JOIN aisles a ON r.aisle_id = a.id
            WHERE a.zone_id = z.id) as bin_count,
           (SELECT COUNT(*) 
            FROM inventory i
            JOIN bins b ON i.bin_id = b.id
            JOIN racks r ON b.rack_id = r.id
            JOIN aisles a ON r.aisle_id = a.id
            WHERE a.zone_id = z.id AND i.status = 'available') as inventory_count
    FROM zones z
    WHERE z.warehouse_id = ?
    ORDER BY z.created_at
", [$warehouse_id]);

// Fetch recent inventory movements
$recent_movements = $db->fetchAll("
    SELECT sm.*, p.sku, p.name as product_name, u.full_name as performed_by_name
    FROM stock_movements sm
    JOIN products p ON sm.product_id = p.id
    JOIN users u ON sm.performed_by = u.id
    JOIN bins b ON (sm.from_bin_id = b.id OR sm.to_bin_id = b.id)
    JOIN racks r ON b.rack_id = r.id
    JOIN aisles a ON r.aisle_id = a.id
    JOIN zones z ON a.zone_id = z.id
    WHERE z.warehouse_id = ?
    ORDER BY sm.created_at DESC
    LIMIT 10
", [$warehouse_id]);

// Fetch top products in this warehouse
$top_products = $db->fetchAll("
    SELECT p.sku, p.name, SUM(i.quantity) as total_quantity, COUNT(DISTINCT i.bin_id) as bin_count
    FROM inventory i
    JOIN products p ON i.product_id = p.id
    WHERE i.warehouse_id = ? AND i.status = 'available'
    GROUP BY p.id
    ORDER BY total_quantity DESC
    LIMIT 5
", [$warehouse_id]);

// Calculate occupancy
$capacity_info = $db->fetchOne("
    SELECT 
        w.total_capacity,
        COALESCE(SUM(b.current_volume), 0) as used_capacity
    FROM warehouses w
    LEFT JOIN zones z ON w.id = z.warehouse_id
    LEFT JOIN aisles a ON z.id = a.zone_id
    LEFT JOIN racks r ON a.id = r.aisle_id
    LEFT JOIN bins b ON r.id = b.rack_id
    WHERE w.id = ?
    GROUP BY w.id
", [$warehouse_id]);

$occupancy_percentage = 0;
if ($capacity_info && $capacity_info['total_capacity'] > 0) {
    $occupancy_percentage = ($capacity_info['used_capacity'] / $capacity_info['total_capacity']) * 100;
}

$pageTitle = $warehouse['name'];
include VIEWS_PATH . '/warehouse-details.view.php';
