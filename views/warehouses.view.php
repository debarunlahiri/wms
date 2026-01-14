<?php include __DIR__ . '/partials/header.php'; ?>

<div class="page-header">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="page-title">Warehouses</h1>
            <p class="page-subtitle">Manage warehouse locations and configurations</p>
        </div>
        <?php if ($auth->hasPermission('warehouse.manage')): ?>
            <button onclick="openCreateModal()" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                <span>Add Warehouse</span>
            </button>
        <?php endif; ?>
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
                    <th>Code</th>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Manager</th>
                    <th>Capacity</th>
                    <th>Zones</th>
                    <th>Inventory Items</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($warehouses)): ?>
                    <tr>
                        <td colspan="9" style="text-align: center; color: var(--gray-500); padding: 2rem;">
                            No warehouses found. Create your first warehouse to get started.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($warehouses as $warehouse): ?>
                        <tr>
                            <td><strong>
                                    <?php echo htmlspecialchars($warehouse['code']); ?>
                                </strong></td>
                            <td>
                                <?php echo htmlspecialchars($warehouse['name']); ?>
                            </td>
                            <td>
                                <div style="font-size: 0.875rem;">
                                    <?php echo htmlspecialchars($warehouse['city']); ?>,
                                    <?php echo htmlspecialchars($warehouse['state']); ?>
                                </div>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($warehouse['manager_name'] ?? 'N/A'); ?>
                            </td>
                            <td>
                                <?php echo number_format($warehouse['total_capacity'], 2); ?> m³
                            </td>
                            <td><span class="badge badge-primary">
                                    <?php echo $warehouse['zone_count']; ?>
                                </span></td>
                            <td><span class="badge badge-success">
                                    <?php echo $warehouse['inventory_count']; ?>
                                </span></td>
                            <td>
                                <?php if ($warehouse['is_active']): ?>
                                    <span class="badge badge-success">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-gray">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo BASE_PATH; ?>/warehouse-details.php?id=<?php echo $warehouse['id']; ?>"
                                    class="btn" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Create Warehouse Modal -->
<div id="createModal"
    style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div
        style="background: white; border-radius: var(--radius-xl); padding: 2rem; max-width: 600px; width: 90%; max-height: 90vh; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.5rem; font-weight: 700;">Create New Warehouse</h2>
            <button onclick="closeCreateModal()"
                style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--gray-500);">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form method="POST" action="">
            <input type="hidden" name="action" value="create">

            <div class="form-group">
                <label for="code">Warehouse Code *</label>
                <input type="text" id="code" name="code" class="form-control" required placeholder="e.g., WH-UP-02">
            </div>

            <div class="form-group">
                <label for="name">Warehouse Name *</label>
                <input type="text" id="name" name="name" class="form-control" required
                    placeholder="e.g., Delhi Distribution Center">
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" class="form-control" rows="2"
                    placeholder="Street address"></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="city">City *</label>
                    <input type="text" id="city" name="city" class="form-control" required placeholder="City">
                </div>

                <div class="form-group">
                    <label for="state">State *</label>
                    <input type="text" id="state" name="state" class="form-control" required placeholder="State">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="postal_code">Postal Code</label>
                    <input type="text" id="postal_code" name="postal_code" class="form-control"
                        placeholder="Postal code">
                </div>

                <div class="form-group">
                    <label for="total_capacity">Total Capacity (m³) *</label>
                    <input type="number" id="total_capacity" name="total_capacity" class="form-control" required
                        step="0.01" placeholder="10000.00">
                </div>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <i class="fas fa-save"></i>
                    <span>Create Warehouse</span>
                </button>
                <button type="button" onclick="closeCreateModal()" class="btn"
                    style="flex: 1; background: var(--gray-200); color: var(--gray-700);">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCreateModal() {
        document.getElementById('createModal').style.display = 'flex';
    }

    function closeCreateModal() {
        document.getElementById('createModal').style.display = 'none';
    }

    // Close modal on outside click
    document.getElementById('createModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeCreateModal();
        }
    });
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>