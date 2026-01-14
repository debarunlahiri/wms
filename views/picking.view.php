<?php include __DIR__ . '/partials/header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Picking Tasks</h1>
        <p class="page-subtitle">Directed picking for order fulfillment</p>
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Seq</th>
                    <th>Order Number</th>
                    <th>SKU</th>
                    <th>Product</th>
                    <th>From Location</th>
                    <th>Quantity</th>
                    <th>Assigned To</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($picking_tasks)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center; color: var(--gray-500); padding: 2rem;">
                            No pending picking tasks.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($picking_tasks as $task): ?>
                        <tr>
                            <td><strong>
                                    <?php echo $task['sequence_order'] ?? '-'; ?>
                                </strong></td>
                            <td>
                                <?php echo htmlspecialchars($task['order_number']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($task['sku']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($task['product_name']); ?>
                            </td>
                            <td><code
                                    style="font-size: 0.8125rem;"><?php echo htmlspecialchars($task['full_location_code']); ?></code>
                            </td>
                            <td>
                                <?php echo number_format($task['quantity'], 2); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($task['assigned_to_name'] ?? 'Unassigned'); ?>
                            </td>
                            <td>
                                <span class="badge <?php
                                echo $task['status'] == 'in_progress' ? 'badge-primary' :
                                    ($task['status'] == 'assigned' ? 'badge-warning' : 'badge-gray');
                                ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $task['status'])); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>