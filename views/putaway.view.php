<?php include __DIR__ . '/partials/header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Putaway Tasks</h1>
        <p class="page-subtitle">Directed putaway for received inventory</p>
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Task ID</th>
                    <th>SKU</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>To Location</th>
                    <th>Priority</th>
                    <th>Assigned To</th>
                    <th>Status</th>
                    <th>System Suggested</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($putaway_tasks)): ?>
                    <tr>
                        <td colspan="9" style="text-align: center; color: var(--gray-500); padding: 2rem;">
                            No pending putaway tasks.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($putaway_tasks as $task): ?>
                        <tr>
                            <td><strong>#
                                    <?php echo $task['id']; ?>
                                </strong></td>
                            <td>
                                <?php echo htmlspecialchars($task['sku']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($task['product_name']); ?>
                            </td>
                            <td>
                                <?php echo number_format($task['quantity'], 2); ?>
                            </td>
                            <td><code
                                    style="font-size: 0.8125rem;"><?php echo htmlspecialchars($task['full_location_code']); ?></code>
                            </td>
                            <td>
                                <span class="badge <?php
                                echo $task['priority'] == 'urgent' ? 'badge-error' :
                                    ($task['priority'] == 'high' ? 'badge-warning' : 'badge-primary');
                                ?>">
                                    <?php echo strtoupper($task['priority']); ?>
                                </span>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($task['assigned_to_name'] ?? 'Unassigned'); ?>
                            </td>
                            <td>
                                <span class="badge <?php
                                echo $task['status'] == 'in_progress' ? 'badge-primary' : 'badge-warning';
                                ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $task['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($task['suggested_by_system']): ?>
                                    <i class="fas fa-robot" style="color: var(--primary-600);" title="System suggested"></i>
                                <?php else: ?>
                                    <i class="fas fa-user" style="color: var(--gray-400);" title="Manual"></i>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>