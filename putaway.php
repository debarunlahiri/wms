<?php
require_once __DIR__ . '/includes/bootstrap.php';
$auth->requireLogin();
$db = Database::getInstance();
$currentUser = $auth->getCurrentUser();

$putaway_tasks = $db->fetchAll("
    SELECT pt.*, p.sku, p.name as product_name, b.full_location_code,
           u.full_name as assigned_to_name
    FROM putaway_tasks pt
    JOIN products p ON pt.product_id = p.id
    JOIN bins b ON pt.to_bin_id = b.id
    LEFT JOIN users u ON pt.assigned_to = u.id
    WHERE pt.status IN ('pending', 'assigned', 'in_progress')
    ORDER BY 
        CASE pt.priority
            WHEN 'urgent' THEN 1
            WHEN 'high' THEN 2
            WHEN 'medium' THEN 3
            WHEN 'low' THEN 4
        END,
        pt.created_at ASC
");

$pageTitle = 'Putaway Tasks';
include VIEWS_PATH . '/putaway.view.php';
