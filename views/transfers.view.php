<?php include __DIR__ . '/partials/header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Stock Transfers</h1>
        <p class="page-subtitle">Inter-warehouse and bin-to-bin transfers</p>
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Transfer Number</th>
                    <th>From Warehouse</th>
                    <th>To Warehouse</th>
                    <th>Items</th>
                    <th>Requested By</th>
                    <th>Approved By</th>
                    <th>Status</th>
                    <th>Shipped Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transfers)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center; color: var(--gray-500); padding: 2rem;">
                            No transfer records found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($transfers as $transfer): ?>
                        <tr>
                            <td><strong>
                                    <?php echo htmlspecialchars($transfer['transfer_number']); ?>
                                </strong></td>
                            <td>
                                <?php echo htmlspecialchars($transfer['from_warehouse_name']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($transfer['to_warehouse_name']); ?>
                            </td>
                            <td>
                                <?php echo $transfer['item_count']; ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($transfer['requested_by_name']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($transfer['approved_by_name'] ?? 'Pending'); ?>
                            </td>
                            <td>
                                <span class="badge <?php
                                echo $transfer['status'] == 'received' ? 'badge-success' :
                                    ($transfer['status'] == 'in_transit' ? 'badge-primary' :
                                        ($transfer['status'] == 'pending' ? 'badge-warning' : 'badge-gray'));
                                ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $transfer['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <?php echo $transfer['shipped_date'] ? Utils::formatDate($transfer['shipped_date'], 'M d, Y') : '-'; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>