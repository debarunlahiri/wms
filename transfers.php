<?php
require_once __DIR__ . '/includes/bootstrap.php';
$auth->requireLogin();
$db = Database::getInstance();
$currentUser = $auth->getCurrentUser();

$transfers = $db->fetchAll("
    SELECT st.*, 
           w1.name as from_warehouse_name, w2.name as to_warehouse_name,
           u1.full_name as requested_by_name, u2.full_name as approved_by_name,
           COUNT(ti.id) as item_count
    FROM stock_transfers st
    JOIN warehouses w1 ON st.from_warehouse_id = w1.id
    JOIN warehouses w2 ON st.to_warehouse_id = w2.id
    JOIN users u1 ON st.requested_by = u1.id
    LEFT JOIN users u2 ON st.approved_by = u2.id
    LEFT JOIN transfer_items ti ON st.id = ti.transfer_id
    GROUP BY st.id
    ORDER BY st.created_at DESC
");

$pageTitle = 'Stock Transfers';
include VIEWS_PATH . '/transfers.view.php';
