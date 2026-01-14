<?php include __DIR__ . '/partials/header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Inventory</h1>
        <p class="page-subtitle">Bin-level stock tracking and management</p>
    </div>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <?php echo $_SESSION['success'];
        unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <?php echo $_SESSION['error'];
        unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Warehouse</th>
                    <th>Location</th>
                    <th>SKU</th>
                    <th>Product</th>
                    <th>Barcode</th>
                    <th>Quantity</th>
                    <th>Reserved</th>
                    <th>Available</th>
                    <th>Batch/Serial</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($inventory)): ?>
                    <tr>
                        <td colspan="11" style="text-align: center; color: var(--gray-500); padding: 2rem;">
                            No inventory records found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($inventory as $item): ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars($item['warehouse_name']); ?>
                            </td>
                            <td><code
                                    style="font-size: 0.8125rem;"><?php echo htmlspecialchars($item['full_location_code'] ?? 'N/A'); ?></code>
                            </td>
                            <td><strong>
                                    <?php echo htmlspecialchars($item['sku']); ?>
                                </strong></td>
                            <td>
                                <?php echo htmlspecialchars($item['product_name']); ?>
                            </td>
                            <td><code style="font-size: 0.875rem;"><?php echo htmlspecialchars($item['barcode']); ?></code></td>
                            <td>
                                <?php echo number_format($item['quantity'], 2); ?>
                            </td>
                            <td>
                                <?php echo number_format($item['reserved_quantity'], 2); ?>
                            </td>
                            <td><strong>
                                    <?php echo number_format($item['available_quantity'], 2); ?>
                                </strong></td>
                            <td style="font-size: 0.875rem;">
                                <?php if ($item['batch_number']): ?>
                                    Batch:
                                    <?php echo htmlspecialchars($item['batch_number']); ?>
                                <?php elseif ($item['serial_number']): ?>
                                    SN:
                                    <?php echo htmlspecialchars($item['serial_number']); ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge badge-success">
                                    <?php echo ucfirst($item['status']); ?>
                                </span>
                            </td>
                            <td>
                                <button onclick="openEditModal(this)"
                                    data-inventory='<?php echo htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8'); ?>'
                                    class="btn"
                                    style="padding: 0.5rem 1rem; font-size: 0.875rem; background: var(--primary-100); color: var(--primary-700);">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Inventory Modal -->
<div id="editModal"
    style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div
        style="background: white; border-radius: var(--radius-xl); padding: 2rem; max-width: 600px; width: 90%; max-height: 90vh; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.5rem; font-weight: 700;">Edit Inventory</h2>
            <button onclick="closeEditModal()"
                style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--gray-500);">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form method="POST" action="">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="inventory_id" id="edit_inventory_id">

            <div class="form-group">
                <label>Product</label>
                <input type="text" id="edit_product_name" class="form-control" disabled>
            </div>

            <div class="form-group">
                <label>Location</label>
                <input type="text" id="edit_location" class="form-control" disabled>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="edit_quantity">Total Quantity *</label>
                    <input type="number" id="edit_quantity" name="quantity" class="form-control" required step="0.01"
                        min="0">
                </div>

                <div class="form-group">
                    <label for="edit_reserved_quantity">Reserved Quantity *</label>
                    <input type="number" id="edit_reserved_quantity" name="reserved_quantity" class="form-control"
                        required step="0.01" min="0">
                </div>
            </div>

            <div class="form-group">
                <label for="edit_status">Status *</label>
                <select id="edit_status" name="status" class="form-control" required>
                    <option value="available">Available</option>
                    <option value="reserved">Reserved</option>
                    <option value="quarantine">Quarantine</option>
                    <option value="damaged">Damaged</option>
                </select>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <i class="fas fa-save"></i>
                    <span>Update Inventory</span>
                </button>
                <button type="button" onclick="closeEditModal()" class="btn"
                    style="flex: 1; background: var(--gray-200); color: var(--gray-700);">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(button) {
        try {
            const item = JSON.parse(button.getAttribute('data-inventory'));

            document.getElementById('edit_inventory_id').value = item.id;
            document.getElementById('edit_product_name').value = item.sku + ' - ' + item.product_name;
            document.getElementById('edit_location').value = item.full_location_code || 'N/A';
            document.getElementById('edit_quantity').value = item.quantity;
            document.getElementById('edit_reserved_quantity').value = item.reserved_quantity;
            document.getElementById('edit_status').value = item.status;

            document.getElementById('editModal').style.display = 'flex';
        } catch (error) {
            console.error('Error opening edit modal:', error);
            alert('Error loading inventory data. Please try again.');
        }
    }

    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }

    document.getElementById('editModal').addEventListener('click', function (e) {
        if (e.target === this) closeEditModal();
    });
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>