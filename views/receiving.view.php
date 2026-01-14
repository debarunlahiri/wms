<?php include __DIR__ . '/partials/header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Receiving</h1>
        <p class="page-subtitle">Inbound shipment receiving and quality control</p>
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>PO Number</th>
                    <th>Warehouse</th>
                    <th>Received By</th>
                    <th>Items Received</th>
                    <th>Receiving Date</th>
                    <th>Status</th>
                    <th>Completed</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($receiving_sessions)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--gray-500); padding: 2rem;">
                            No receiving sessions found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($receiving_sessions as $session): ?>
                        <tr>
                            <td><strong>
                                    <?php echo htmlspecialchars($session['po_number']); ?>
                                </strong></td>
                            <td>
                                <?php echo htmlspecialchars($session['warehouse_name']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($session['received_by_name']); ?>
                            </td>
                            <td>
                                <?php echo $session['items_received']; ?>
                            </td>
                            <td>
                                <?php echo Utils::formatDate($session['receiving_date'], 'M d, Y H:i'); ?>
                            </td>
                            <td>
                                <span class="badge <?php
                                echo $session['status'] == 'completed' ? 'badge-success' :
                                    ($session['status'] == 'in_progress' ? 'badge-warning' : 'badge-gray');
                                ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $session['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <?php echo $session['completed_at'] ? Utils::formatDate($session['completed_at'], 'M d, Y H:i') : '-'; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>