<?php include __DIR__ . '/partials/header.php'; ?>

<div class="page-header">
    <div class="flex items-center justify-between">
        <div>
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                <a href="<?php echo BASE_PATH; ?>/warehouses.php"
                    style="color: var(--gray-500); text-decoration: none;">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="page-title" style="margin: 0;">
                    <?php echo htmlspecialchars($warehouse['name']); ?>
                </h1>
                <?php if ($warehouse['is_active']): ?>
                    <span class="badge badge-success">Active</span>
                <?php else: ?>
                    <span class="badge badge-gray">Inactive</span>
                <?php endif; ?>
            </div>
            <p class="page-subtitle">
                <i class="fas fa-map-marker-alt"></i>
                <?php echo htmlspecialchars($warehouse['city']); ?>,
                <?php echo htmlspecialchars($warehouse['state']); ?>
                <span style="margin: 0 0.5rem;">•</span>
                <strong>Code:</strong>
                <?php echo htmlspecialchars($warehouse['code']); ?>
            </p>
        </div>
    </div>
</div>

<!-- Statistics Grid -->
<div class="stats-grid" style="margin-bottom: 2rem;">
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-value">
                    <?php echo $stats['total_zones']; ?>
                </div>
                <div class="stat-label">Total Zones</div>
            </div>
            <div class="stat-icon primary">
                <i class="fas fa-layer-group"></i>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-value">
                    <?php echo number_format($stats['total_bins']); ?>
                </div>
                <div class="stat-label">Storage Bins</div>
            </div>
            <div class="stat-icon success">
                <i class="fas fa-cube"></i>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-value">
                    <?php echo number_format($stats['unique_products']); ?>
                </div>
                <div class="stat-label">Unique Products</div>
            </div>
            <div class="stat-icon warning">
                <i class="fas fa-box"></i>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-value">
                    <?php echo number_format($stats['total_inventory_quantity']); ?>
                </div>
                <div class="stat-label">Total Units</div>
            </div>
            <div class="stat-icon primary">
                <i class="fas fa-boxes"></i>
            </div>
        </div>
    </div>
</div>

<!-- Warehouse Info & Occupancy -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Warehouse Information</h3>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div>
                <div style="margin-bottom: 1rem;">
                    <div style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">Address</div>
                    <div style="font-weight: 500;">
                        <?php echo htmlspecialchars($warehouse['address']); ?>
                    </div>
                </div>

                <div style="margin-bottom: 1rem;">
                    <div style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">City & State</div>
                    <div style="font-weight: 500;">
                        <?php echo htmlspecialchars($warehouse['city']); ?>,
                        <?php echo htmlspecialchars($warehouse['state']); ?>
                    </div>
                </div>

                <div>
                    <div style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">Postal Code</div>
                    <div style="font-weight: 500;">
                        <?php echo htmlspecialchars($warehouse['postal_code']); ?>
                    </div>
                </div>
            </div>

            <div>
                <div style="margin-bottom: 1rem;">
                    <div style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">Manager</div>
                    <div style="font-weight: 500;">
                        <?php echo htmlspecialchars($warehouse['manager_name'] ?? 'Not assigned'); ?>
                    </div>
                </div>

                <div style="margin-bottom: 1rem;">
                    <div style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">Total Capacity
                    </div>
                    <div style="font-weight: 500;">
                        <?php echo number_format($warehouse['total_capacity'], 2); ?> m³
                    </div>
                </div>

                <div>
                    <div style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">Created</div>
                    <div style="font-weight: 500;">
                        <?php echo Utils::formatDate($warehouse['created_at'], 'M d, Y'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Occupancy</h3>
        </div>

        <div style="text-align: center; padding: 1rem 0;">
            <div style="font-size: 3rem; font-weight: 700; color: <?php
            echo $occupancy_percentage >= 90 ? 'var(--error-600)' :
                ($occupancy_percentage >= 70 ? 'var(--warning-600)' : 'var(--success-600)');
            ?>;">
                <?php echo number_format($occupancy_percentage, 1); ?>%
            </div>
            <div style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 1rem;">Current Occupancy</div>

            <div
                style="height: 12px; background: var(--gray-200); border-radius: 6px; overflow: hidden; margin-bottom: 1rem;">
                <div style="width: <?php echo min($occupancy_percentage, 100); ?>%; height: 100%; background: <?php
                    echo $occupancy_percentage >= 90 ? 'var(--error-600)' :
                        ($occupancy_percentage >= 70 ? 'var(--warning-600)' : 'var(--success-600)');
                    ?>; transition: width 0.3s ease;"></div>
            </div>

            <div style="display: flex; justify-content: space-between; font-size: 0.875rem; color: var(--gray-600);">
                <span>Used:
                    <?php echo number_format($capacity_info['used_capacity'], 2); ?> m³
                </span>
                <span>Total:
                    <?php echo number_format($capacity_info['total_capacity'], 2); ?> m³
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Zones -->
<div class="card" style="margin-bottom: 2rem;">
    <div class="card-header">
        <h3 class="card-title">Zones</h3>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Aisles</th>
                    <th>Bins</th>
                    <th>Inventory Items</th>
                    <th>Temperature Controlled</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($zones)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center; color: var(--gray-500); padding: 2rem;">
                            No zones configured for this warehouse.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($zones as $zone): ?>
                        <tr>
                            <td><strong>
                                    <?php echo htmlspecialchars($zone['code']); ?>
                                </strong></td>
                            <td>
                                <?php echo htmlspecialchars($zone['name']); ?>
                            </td>
                            <td>
                                <span class="badge badge-primary">
                                    <?php echo ucfirst(str_replace('_', ' ', $zone['zone_type'])); ?>
                                </span>
                            </td>
                            <td>
                                <?php echo $zone['aisle_count']; ?>
                            </td>
                            <td>
                                <?php echo $zone['bin_count']; ?>
                            </td>
                            <td>
                                <?php echo $zone['inventory_count']; ?>
                            </td>
                            <td>
                                <?php if ($zone['temperature_controlled']): ?>
                                    <i class="fas fa-snowflake" style="color: var(--primary-600);"
                                        title="<?php echo htmlspecialchars($zone['temperature_range']); ?>"></i>
                                    <?php echo htmlspecialchars($zone['temperature_range']); ?>
                                <?php else: ?>
                                    <span style="color: var(--gray-400);">No</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($zone['is_active']): ?>
                                    <span class="badge badge-success">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-gray">Inactive</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Two Column Layout -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
    <!-- Top Products -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Top Products by Quantity</h3>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Product</th>
                        <th>Total Qty</th>
                        <th>Bins</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($top_products)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--gray-500); padding: 2rem;">
                                No products in this warehouse.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($top_products as $product): ?>
                            <tr>
                                <td><strong>
                                        <?php echo htmlspecialchars($product['sku']); ?>
                                    </strong></td>
                                <td>
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </td>
                                <td>
                                    <?php echo number_format($product['total_quantity'], 2); ?>
                                </td>
                                <td>
                                    <?php echo $product['bin_count']; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Movements -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Recent Stock Movements</h3>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Type</th>
                        <th>Qty</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recent_movements)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--gray-500); padding: 2rem;">
                                No recent movements.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recent_movements as $movement): ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 500;">
                                        <?php echo htmlspecialchars($movement['sku']); ?>
                                    </div>
                                    <div style="font-size: 0.875rem; color: var(--gray-600);">
                                        <?php echo htmlspecialchars($movement['product_name']); ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-primary" style="font-size: 0.75rem;">
                                        <?php echo ucfirst(str_replace('_', ' ', $movement['movement_type'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo number_format($movement['quantity'], 2); ?>
                                </td>
                                <td style="font-size: 0.875rem;">
                                    <?php echo Utils::formatDate($movement['created_at'], 'M d, H:i'); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>