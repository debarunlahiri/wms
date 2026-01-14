<?php include __DIR__ . '/partials/header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Orders</h1>
        <p class="page-subtitle">Manage outbound orders and fulfillment</p>
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Customer</th>
                    <th>Warehouse</th>
                    <th>Priority</th>
                    <th>Items</th>
                    <th>Total Qty</th>
                    <th>Required Date</th>
                    <th>Status</th>
                    <th>Strategy</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="9" style="text-align: center; color: var(--gray-500); padding: 2rem;">
                            No orders found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong>
                                    <?php echo htmlspecialchars($order['order_number']); ?>
                                </strong></td>
                            <td>
                                <?php echo htmlspecialchars($order['customer_name']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($order['warehouse_name']); ?>
                            </td>
                            <td>
                                <span class="badge <?php
                                echo $order['priority'] == 'urgent' ? 'badge-error' :
                                    ($order['priority'] == 'high' ? 'badge-warning' : 'badge-primary');
                                ?>">
                                    <?php echo strtoupper($order['priority']); ?>
                                </span>
                            </td>
                            <td>
                                <?php echo $order['item_count']; ?>
                            </td>
                            <td>
                                <?php echo number_format($order['total_items']); ?>
                            </td>
                            <td>
                                <?php echo Utils::formatDate($order['required_date'], 'M d, Y'); ?>
                            </td>
                            <td>
                                <span class="badge <?php
                                echo in_array($order['status'], ['pending']) ? 'badge-warning' :
                                    (in_array($order['status'], ['picking', 'packing']) ? 'badge-primary' :
                                        (in_array($order['status'], ['shipped']) ? 'badge-success' : 'badge-gray'));
                                ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td style="font-size: 0.875rem;">
                                <?php echo ucfirst($order['picking_strategy']); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>