<?php
require_once __DIR__ . '/includes/bootstrap.php';
$auth->requireLogin();

$db = Database::getInstance();
$currentUser = $auth->getCurrentUser();

// Fetch orders with items count
$orders = $db->fetchAll("
    SELECT o.*, w.name as warehouse_name,
           COUNT(oi.id) as item_count,
           SUM(oi.requested_quantity) as total_items
    FROM orders o
    JOIN warehouses w ON o.warehouse_id = w.id
    LEFT JOIN order_items oi ON o.id = oi.order_id
    GROUP BY o.id
    ORDER BY 
        CASE o.priority
            WHEN 'urgent' THEN 1
            WHEN 'high' THEN 2
            WHEN 'medium' THEN 3
            WHEN 'low' THEN 4
        END,
        o.created_at DESC
");

$pageTitle = 'Orders';
include VIEWS_PATH . '/orders.view.php';
