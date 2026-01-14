<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo $pageTitle ?? 'Dashboard'; ?> -
        <?php echo APP_NAME; ?>
    </title>
    <link rel="stylesheet" href="<?php echo BASE_PATH; ?>/assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <!-- Mobile Header Bar -->
    <div class="mobile-header">
        <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle Menu">
            <i class="fas fa-bars"></i>
        </button>
        <div class="mobile-header-title">WMS</div>
    </div>

    <div class="dashboard-layout">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="fas fa-warehouse"></i>
                </div>
                <div class="sidebar-title">WMS</div>
            </div>

            <nav>
                <ul class="sidebar-nav">
                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/dashboard.php"
                            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                            <i class="fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/warehouses.php"
                            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'warehouses.php' ? 'active' : ''; ?>">
                            <i class="fas fa-warehouse"></i>
                            <span>Warehouses</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/products.php"
                            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">
                            <i class="fas fa-box"></i>
                            <span>Products</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/inventory.php"
                            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'inventory.php' ? 'active' : ''; ?>">
                            <i class="fas fa-boxes"></i>
                            <span>Inventory</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/receiving.php"
                            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'receiving.php' ? 'active' : ''; ?>">
                            <i class="fas fa-truck-loading"></i>
                            <span>Receiving</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/putaway.php"
                            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'putaway.php' ? 'active' : ''; ?>">
                            <i class="fas fa-dolly"></i>
                            <span>Putaway</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/picking.php"
                            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'picking.php' ? 'active' : ''; ?>">
                            <i class="fas fa-hand-holding-box"></i>
                            <span>Picking</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/orders.php"
                            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
                            <i class="fas fa-shopping-cart"></i>
                            <span>Orders</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/cycle-counting.php"
                            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'cycle-counting.php' ? 'active' : ''; ?>">
                            <i class="fas fa-clipboard-check"></i>
                            <span>Cycle Counting</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/transfers.php"
                            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'transfers.php' ? 'active' : ''; ?>">
                            <i class="fas fa-exchange-alt"></i>
                            <span>Transfers</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/reports.php"
                            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>">
                            <i class="fas fa-chart-bar"></i>
                            <span>Reports</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo BASE_PATH; ?>/settings.php"
                            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </a>
                    </li>

                    <li class="nav-item"
                        style="margin-top: auto; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1);">
                        <div style="padding: 0.75rem 1rem; color: rgba(255,255,255,0.6); font-size: 0.75rem;">
                            <div style="font-weight: 600; color: rgba(255,255,255,0.9); margin-bottom: 0.25rem;">
                                <?php echo htmlspecialchars($currentUser['full_name']); ?>
                            </div>
                            <div>
                                <?php echo htmlspecialchars($currentUser['role_name']); ?>
                            </div>
                        </div>
                    </li>

                    <li class="nav-item">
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