<?php
require_once __DIR__ . '/includes/bootstrap.php';
$auth->requireLogin();
$db = Database::getInstance();
$currentUser = $auth->getCurrentUser();

$receiving_sessions = $db->fetchAll("
    SELECT rs.*, po.po_number, w.name as warehouse_name, u.full_name as received_by_name,
           COUNT(ri.id) as items_received
    FROM receiving_sessions rs
    JOIN purchase_orders po ON rs.po_id = po.id
    JOIN warehouses w ON rs.warehouse_id = w.id
    JOIN users u ON rs.received_by = u.id
    LEFT JOIN received_items ri ON rs.id = ri.receiving_session_id
    GROUP BY rs.id
    ORDER BY rs.receiving_date DESC
    LIMIT 50
");

$pageTitle = 'Receiving';
include VIEWS_PATH . '/receiving.view.php';
