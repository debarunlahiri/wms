<?php
require_once __DIR__ . '/includes/bootstrap.php';
$auth->requireLogin();

$db = Database::getInstance();
$currentUser = $auth->getCurrentUser();

// Handle product operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $sku = Utils::sanitize($_POST['sku']);
        $barcode = Utils::sanitize($_POST['barcode']);
        $name = Utils::sanitize($_POST['name']);
        $description = Utils::sanitize($_POST['description']);
        $category_id = intval($_POST['category_id']);
        $unit_of_measure = Utils::sanitize($_POST['unit_of_measure']);
        $weight = floatval($_POST['weight']);
        $reorder_point = intval($_POST['reorder_point']);
        $reorder_quantity = intval($_POST['reorder_quantity']);
        $abc_classification = Utils::sanitize($_POST['abc_classification']);

        try {
            $db->execute(
                "INSERT INTO products (sku, barcode, name, description, category_id, unit_of_measure, weight, reorder_point, reorder_quantity, abc_classification) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [$sku, $barcode, $name, $description, $category_id, $unit_of_measure, $weight, $reorder_point, $reorder_quantity, $abc_classification]
            );

            $auth->logActivity($currentUser['id'], 'create_product', 'product', $db->lastInsertId());
            $_SESSION['success'] = 'Product created successfully!';
        } catch (Exception $e) {
            $_SESSION['error'] = 'Failed to create product: ' . $e->getMessage();
        }

        header('Location: ' . BASE_PATH . '/products.php');
        exit;
    }

    if ($action === 'update') {
        $product_id = intval($_POST['product_id']);
        $sku = Utils::sanitize($_POST['sku']);
        $barcode = Utils::sanitize($_POST['barcode']);
        $name = Utils::sanitize($_POST['name']);
        $description = Utils::sanitize($_POST['description']);
        $category_id = intval($_POST['category_id']);
        $unit_of_measure = Utils::sanitize($_POST['unit_of_measure']);
        $weight = floatval($_POST['weight']);
        $reorder_point = intval($_POST['reorder_point']);
        $reorder_quantity = intval($_POST['reorder_quantity']);
        $abc_classification = Utils::sanitize($_POST['abc_classification']);

        try {
            $db->execute(
                "UPDATE products 
                 SET sku = ?, barcode = ?, name = ?, description = ?, category_id = ?, 
                     unit_of_measure = ?, weight = ?, reorder_point = ?, reorder_quantity = ?, 
                     abc_classification = ?
                 WHERE id = ?",
                [
                    $sku,
                    $barcode,
                    $name,
                    $description,
                    $category_id,
                    $unit_of_measure,
                    $weight,
                    $reorder_point,
                    $reorder_quantity,
                    $abc_classification,
                    $product_id
                ]
            );

            $auth->logActivity($currentUser['id'], 'update_product', 'product', $product_id);
            $_SESSION['success'] = 'Product updated successfully!';
        } catch (Exception $e) {
            $_SESSION['error'] = 'Failed to update product: ' . $e->getMessage();
        }

        header('Location: ' . BASE_PATH . '/products.php');
        exit;
    }
}

// Fetch products with inventory summary
$products = $db->fetchAll("
    SELECT p.*, c.name as category_name,
           COALESCE(SUM(i.quantity), 0) as total_quantity,
           COALESCE(SUM(i.available_quantity), 0) as available_quantity
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN inventory i ON p.id = i.product_id AND i.status = 'available'
    WHERE p.is_active = 1
    GROUP BY p.id
    ORDER BY p.created_at DESC
");

// Fetch categories for dropdown
$categories = $db->fetchAll("SELECT * FROM categories ORDER BY name");

$pageTitle = 'Products';
include VIEWS_PATH . '/products.view.php';
