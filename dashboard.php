<?php
require_once __DIR__ . '/includes/bootstrap.php';

// Require authentication
$auth->requireLogin();

$db = Database::getInstance();
$currentUser = $auth->getCurrentUser();

// Fetch dashboard statistics
$stats = [];

// Total Products
$stats['total_products'] = $db->fetchOne("SELECT COUNT(*) as count FROM products WHERE is_active = 1")['count'];

// Total Inventory Value (simplified)
$stats['total_inventory'] = $db->fetchOne("SELECT SUM(quantity) as total FROM inventory WHERE status = 'available'")['total'] ?? 0;

// Pending Orders
$stats['pending_orders'] = $db->fetchOne("SELECT COUNT(*) as count FROM orders WHERE status IN ('pending', 'picking')")['count'];

// Low Stock Items
$stats['low_stock'] = $db->fetchOne("
    SELECT COUNT(*) as count 
    FROM (
        SELECT p.id, p.reorder_point, COALESCE(SUM(i.quantity), 0) as total_quantity
        FROM products p 
        LEFT JOIN inventory i ON p.id = i.product_id AND i.status = 'available'
        WHERE p.is_active = 1
        GROUP BY p.id, p.reorder_point
        HAVING total_quantity <= p.reorder_point
    ) as low_stock_items
")['count'] ?? 0;

// Recent Activities
$recentActivities = $db->fetchAll("
    SELECT al.*, u.full_name 
    FROM activity_logs al 
    LEFT JOIN users u ON al.user_id = u.id 
    ORDER BY al.created_at DESC 
    LIMIT 10
");

// Pending Tasks
$pendingPutawayTasks = $db->fetchOne("SELECT COUNT(*) as count FROM putaway_tasks WHERE status IN ('pending', 'assigned')")['count'];
$pendingPickingTasks = $db->fetchOne("SELECT COUNT(*) as count FROM picking_tasks WHERE status IN ('pending', 'assigned')")['count'];

// Top Products by Movement
$topProducts = $db->fetchAll("
    SELECT p.sku, p.name, COUNT(sm.id) as movement_count 
    FROM stock_movements sm 
    JOIN products p ON sm.product_id = p.id 
    WHERE sm.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY p.id, p.sku, p.name
    ORDER BY movement_count DESC 
    LIMIT 5
");

include VIEWS_PATH . '/dashboard.view.php';
