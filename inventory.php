<?php
require_once __DIR__ . '/includes/bootstrap.php';
$auth->requireLogin();

$db = Database::getInstance();
$currentUser = $auth->getCurrentUser();

// Handle inventory updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update') {
        $inventory_id = intval($_POST['inventory_id']);
        $quantity = floatval($_POST['quantity']);
        $reserved_quantity = floatval($_POST['reserved_quantity']);
        $status = Utils::sanitize($_POST['status']);

        try {
            $available_quantity = $quantity - $reserved_quantity;

            $db->execute(
                "UPDATE inventory 
                 SET quantity = ?, reserved_quantity = ?, available_quantity = ?, status = ?
                 WHERE id = ?",
                [$quantity, $reserved_quantity, $available_quantity, $status, $inventory_id]
            );

            $auth->logActivity($currentUser['id'], 'update_inventory', 'inventory', $inventory_id);
            $_SESSION['success'] = 'Inventory updated successfully!';
        } catch (Exception $e) {
            $_SESSION['error'] = 'Failed to update inventory: ' . $e->getMessage();
        }

        header('Location: ' . BASE_PATH . '/inventory.php');
        exit;
    }
}

// Fetch inventory with product and location details
$inventory = $db->fetchAll("
    SELECT i.*, p.sku, p.name as product_name, p.barcode,
           b.full_location_code, b.bin_type,
           w.name as warehouse_name
    FROM inventory i
    JOIN products p ON i.product_id = p.id
    JOIN bins b ON i.bin_id = b.id
    JOIN warehouses w ON i.warehouse_id = w.id
    WHERE i.status = 'available'
    ORDER BY w.name, b.full_location_code, p.sku
");

$pageTitle = 'Inventory';
include VIEWS_PATH . '/inventory.view.php';
