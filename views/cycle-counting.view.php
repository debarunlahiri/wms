<?php include __DIR__ . '/partials/header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Cycle Counting</h1>
        <p class="page-subtitle">Inventory accuracy and variance management</p>
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Count Number</th>
                    <th>Warehouse</th>
                    <th>Type</th>
                    <th>Scheduled Date</th>
                    <th>Assigned To</th>
                    <th>Progress</th>
                    <th>Status</th>
                    <th>Blind Count</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($cycle_counts)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center; color: var(--gray-500); padding: 2rem;">
                            No cycle count sessions found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($cycle_counts as $count): ?>
                        <tr>
                            <td><strong>
                                    <?php echo htmlspecialchars($count['count_number']); ?>
                                </strong></td>
                            <td>
                                <?php echo htmlspecialchars($count['warehouse_name']); ?>
                            </td>
                            <td>
                                <span class="badge badge-primary">
                                    <?php echo strtoupper(str_replace('_', ' ', $count['count_type'])); ?>
                                </span>
                            </td>
                            <td>
                                <?php echo $count['scheduled_date'] ? Utils::formatDate($count['scheduled_date'], 'M d, Y') : '-'; ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($count['assigned_to_name'] ?? 'Unassigned'); ?>
                            </td>
                            <td>
                                <?php if ($count['total_items'] > 0): ?>
                                    <?php $progress = ($count['counted_items'] / $count['total_items']) * 100; ?>
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        <div
                                            style="flex: 1; height: 8px; background: var(--gray-200); border-radius: 4px; overflow: hidden;">
                                            <div
                                                style="width: <?php echo $progress; ?>%; height: 100%; background: var(--primary-600);">
                                            </div>
                                        </div>
                                        <span style="font-size: 0.875rem; color: var(--gray-600);">
                                            <?php echo $count['counted_items']; ?>/
                                            <?php echo $count['total_items']; ?>
                                        </span>
                                    </div>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?php
                                echo $count['status'] == 'completed' ? 'badge-success' :
                                    ($count['status'] == 'in_progress' ? 'badge-primary' : 'badge-warning');
                                ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $count['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($count['blind_count']): ?>
                                    <i class="fas fa-eye-slash" style="color: var(--warning-600);" title="Blind count"></i>
                                <?php else: ?>
                                    <i class="fas fa-eye" style="color: var(--gray-400);" title="Regular count"></i>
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