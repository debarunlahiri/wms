<?php include __DIR__ . '/partials/header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Reports & Analytics</h1>
        <p class="page-subtitle">Warehouse performance and inventory insights</p>
    </div>
</div>

<!-- Warehouse Occupancy -->
<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">Warehouse Occupancy</h3>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Warehouse</th>
                    <th>Total Capacity (m³)</th>
                    <th>Used Capacity (m³)</th>
                    <th>Occupancy %</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($warehouse_occupancy as $wh): ?>
                    <tr>
                        <td><strong>
                                <?php echo htmlspecialchars($wh['warehouse_name']); ?>
                            </strong></td>
                        <td>
                            <?php echo number_format($wh['total_capacity'], 2); ?>
                        </td>
                        <td>
                            <?php echo number_format($wh['used_capacity'], 2); ?>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <div
                                    style="flex: 1; height: 8px; background: var(--gray-200); border-radius: 4px; overflow: hidden;">
                                    <div style="width: <?php echo min($wh['occupancy_percentage'], 100); ?>%; height: 100%; background: <?php
                                        echo $wh['occupancy_percentage'] >= 90 ? 'var(--error-600)' :
                                            ($wh['occupancy_percentage'] >= 70 ? 'var(--warning-600)' : 'var(--success-600)');
                                        ?>;"></div>
                                </div>
                                <span style="font-weight: 600; min-width: 50px;">
                                    <?php echo $wh['occupancy_percentage']; ?>%
                                </span>
                            </div>
                        </td>
                        <td>
                            <span class="badge <?php
                            echo $wh['occupancy_percentage'] >= 90 ? 'badge-error' :
                                ($wh['occupancy_percentage'] >= 70 ? 'badge-warning' : 'badge-success');
                            ?>">
                                <?php echo $wh['occupancy_percentage'] >= 90 ? 'Critical' :
                                    ($wh['occupancy_percentage'] >= 70 ? 'High' : 'Normal'); ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Stock Movements Summary -->
<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">Stock Movements (Last 30 Days)</h3>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Movement Type</th>
                    <th>Transaction Count</th>
                    <th>Total Quantity</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($stock_movements_summary)): ?>
                    <tr>
                        <td colspan="3" style="text-align: center; color: var(--gray-500); padding: 2rem;">
                            No stock movements in the last 30 days.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($stock_movements_summary as $movement): ?>
                        <tr>
                            <td>
                                <span class="badge badge-primary">
                                    <?php echo strtoupper(str_replace('_', ' ', $movement['movement_type'])); ?>
                                </span>
                            </td>
                            <td>
                                <?php echo number_format($movement['count']); ?>
                            </td>
                            <td>
                                <?php echo number_format($movement['total_quantity'], 2); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Inventory Summary -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Inventory Summary by Product</h3>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Warehouse</th>
                    <th>SKU</th>
                    <th>Product</th>
                    <th>ABC Class</th>
                    <th>Total Quantity</th>
                    <th>Reserved</th>
                    <th>Available</th>
                    <th>Bin Count</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($inventory_summary)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center; color: var(--gray-500); padding: 2rem;">
                            No inventory data available.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($inventory_summary as $item): ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars($item['warehouse_name']); ?>
                            </td>
                            <td><strong>
                                    <?php echo htmlspecialchars($item['sku']); ?>
                                </strong></td>
                            <td>
                                <?php echo htmlspecialchars($item['product_name']); ?>
                            </td>
                            <td>
                                <span class="badge <?php
                                echo $item['abc_classification'] == 'A' ? 'badge-error' :
                                    ($item['abc_classification'] == 'B' ? 'badge-warning' : 'badge-success');
                                ?>">
                                    <?php echo $item['abc_classification']; ?>
                                </span>
                            </td>
                            <td>
                                <?php echo number_format($item['total_quantity'], 2); ?>
                            </td>
                            <td>
                                <?php echo number_format($item['total_reserved'], 2); ?>
                            </td>
                            <td><strong>
                                    <?php echo number_format($item['total_available'], 2); ?>
                                </strong></td>
                            <td>
                                <?php echo $item['bin_count']; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>