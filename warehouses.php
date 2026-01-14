<?php
require_once __DIR__ . '/includes/bootstrap.php';

// Require authentication
$auth->requireLogin();

$db = Database::getInstance();
$currentUser = $auth->getCurrentUser();

// Handle warehouse operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create' && $auth->hasPermission('warehouse.manage')) {
        $code = Utils::sanitize($_POST['code']);
        $name = Utils::sanitize($_POST['name']);
        $address = Utils::sanitize($_POST['address']);
        $city = Utils::sanitize($_POST['city']);
        $state = Utils::sanitize($_POST['state']);
        $postal_code = Utils::sanitize($_POST['postal_code']);
        $total_capacity = floatval($_POST['total_capacity']);

        try {
            $db->execute(
                "INSERT INTO warehouses (code, name, address, city, state, postal_code, total_capacity, manager_id) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                [$code, $name, $address, $city, $state, $postal_code, $total_capacity, $currentUser['id']]
            );

            $auth->logActivity($currentUser['id'], 'create_warehouse', 'warehouse', $db->lastInsertId());
            $_SESSION['success'] = 'Warehouse created successfully!';
        } catch (Exception $e) {
            $_SESSION['error'] = 'Failed to create warehouse: ' . $e->getMessage();
        }

        header('Location: ' . BASE_PATH . '/warehouses.php');
        exit;
    }
}

// Fetch warehouses
$warehouses = $db->fetchAll("
    SELECT w.*, u.full_name as manager_name,
           (SELECT COUNT(*) FROM zones WHERE warehouse_id = w.id) as zone_count,
           (SELECT COUNT(*) FROM inventory WHERE warehouse_id = w.id) as inventory_count
    FROM warehouses w
    LEFT JOIN users u ON w.manager_id = u.id
    ORDER BY w.created_at DESC
");

include VIEWS_PATH . '/warehouses.view.php';
