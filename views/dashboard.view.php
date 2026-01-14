<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard -
        <?php echo APP_NAME; ?>
    </title>
    <link rel="stylesheet" href="<?php echo BASE_PATH; ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="dashboard-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="fas fa-warehouse"></i>
                </div>
                <div class="sidebar-title">WMS</div>
            </div>

            <nav>
                <ul class="sidebar-nav">
                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/dashboard.php" class="nav-link active">
                            <i class="fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/warehouses.php" class="nav-link">
                            <i class="fas fa-warehouse"></i>
                            <span>Warehouses</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/products.php" class="nav-link">
                            <i class="fas fa-box"></i>
                            <span>Products</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/inventory.php" class="nav-link">
                            <i class="fas fa-boxes"></i>
                            <span>Inventory</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/receiving.php" class="nav-link">
                            <i class="fas fa-truck-loading"></i>
                            <span>Receiving</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/putaway.php" class="nav-link">
                            <i class="fas fa-dolly"></i>
                            <span>Putaway</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/picking.php" class="nav-link">
                            <i class="fas fa-hand-holding-box"></i>
                            <span>Picking</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/orders.php" class="nav-link">
                            <i class="fas fa-shopping-cart"></i>
                            <span>Orders</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/cycle-counting.php" class="nav-link">
                            <i class="fas fa-clipboard-check"></i>
                            <span>Cycle Counting</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/transfers.php" class="nav-link">
                            <i class="fas fa-exchange-alt"></i>
                            <span>Transfers</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/reports.php" class="nav-link">
                            <i class="fas fa-chart-bar"></i>
                            <span>Reports</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/settings.php" class="nav-link">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </a>
                    </li>

                    <li class="nav-item"
                        style="margin-top: auto; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1);">
                        <a href="<?php echo BASE_PATH; ?>/logout.php" class="nav-link">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Dashboard</h1>
                <p class="page-subtitle">Welcome back,
                    <?php echo htmlspecialchars($currentUser['full_name']); ?>! Here's what's happening in your
                    warehouse.
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-value">
                                <?php echo number_format($stats['total_products']); ?>
                            </div>
                            <div class="stat-label">Total Products</div>
                        </div>
                        <div class="stat-icon primary">
                            <i class="fas fa-box"></i>
                        </div>
                    </div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i>
                        <span>Active SKUs</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-value">
                                <?php echo number_format($stats['total_inventory']); ?>
                            </div>
                            <div class="stat-label">Total Units</div>
                        </div>
                        <div class="stat-icon success">
                            <i class="fas fa-boxes"></i>
                        </div>
                    </div>
                    <div class="stat-change positive">
                        <i class="fas fa-check-circle"></i>
                        <span>In Stock</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-value">
                                <?php echo number_format($stats['pending_orders']); ?>
                            </div>
                            <div class="stat-label">Pending Orders</div>
                        </div>
                        <div class="stat-icon warning">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                    <div class="stat-change">
                        <i class="fas fa-clock"></i>
                        <span>Awaiting Fulfillment</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-value">
                                <?php echo number_format($stats['low_stock']); ?>
                            </div>
                            <div class="stat-label">Low Stock Alerts</div>
                        </div>
                        <div class="stat-icon error">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                    <div class="stat-change negative">
                        <i class="fas fa-arrow-down"></i>
                        <span>Needs Reorder</span>
                    </div>
                </div>
            </div>

            <!-- Tasks Overview -->
            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Pending Tasks</h3>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; background: var(--gray-50); border-radius: var(--radius-md);">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <i class="fas fa-dolly" style="color: var(--primary-600);"></i>
                                <span>Putaway Tasks</span>
                            </div>
                            <span class="badge badge-primary">
                                <?php echo $pendingPutawayTasks; ?>
                            </span>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; background: var(--gray-50); border-radius: var(--radius-md);">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <i class="fas fa-hand-holding-box" style="color: var(--success-600);"></i>
                                <span>Picking Tasks</span>
                            </div>
                            <span class="badge badge-success">
                                <?php echo $pendingPickingTasks; ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Top Moving Products (7 Days)</h3>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        <?php if (empty($topProducts)): ?>
                            <p style="color: var(--gray-500); text-align: center; padding: 1rem;">No movement data available
                            </p>
                        <?php else: ?>
                            <?php foreach ($topProducts as $product): ?>
                                <div
                                    style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid var(--gray-200);">
                                    <div>
                                        <div style="font-weight: 500; color: var(--gray-900);">
                                            <?php echo htmlspecialchars($product['name']); ?>
                                        </div>
                                        <div style="font-size: 0.875rem; color: var(--gray-500);">
                                            <?php echo htmlspecialchars($product['sku']); ?>
                                        </div>
                                    </div>
                                    <span class="badge badge-gray">
                                        <?php echo $product['movement_count']; ?> moves
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Activity</h3>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Action</th>
                                <th>Entity</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentActivities)): ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; color: var(--gray-500);">No recent activity
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recentActivities as $activity): ?>
                                    <tr>
                                        <td>
                                            <?php echo htmlspecialchars($activity['full_name'] ?? 'System'); ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-primary">
                                                <?php echo htmlspecialchars($activity['action']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php echo htmlspecialchars($activity['entity_type'] ?? '-'); ?>
                                        </td>
                                        <td>
                                            <?php echo Utils::formatDate($activity['created_at'], 'M d, Y H:i'); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>

</html>