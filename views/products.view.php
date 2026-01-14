<?php include __DIR__ . '/partials/header.php'; ?>

<div class="page-header">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="page-title">Products</h1>
            <p class="page-subtitle">Manage product catalog and SKUs</p>
        </div>
        <button onclick="openCreateModal()" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            <span>Add Product</span>
        </button>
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
                    <th>SKU</th>
                    <th>Barcode</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>ABC Class</th>
                    <th>Total Stock</th>
                    <th>Available</th>
                    <th>Reorder Point</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="10" style="text-align: center; color: var(--gray-500); padding: 2rem;">
                            No products found. Add your first product to get started.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><strong>
                                    <?php echo htmlspecialchars($product['sku']); ?>
                                </strong></td>
                            <td><code style="font-size: 0.875rem;"><?php echo htmlspecialchars($product['barcode']); ?></code>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($product['name']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($product['category_name'] ?? 'N/A'); ?>
                            </td>
                            <td>
                                <span class="badge <?php
                                echo $product['abc_classification'] == 'A' ? 'badge-error' :
                                    ($product['abc_classification'] == 'B' ? 'badge-warning' : 'badge-success');
                                ?>">
                                    <?php echo $product['abc_classification']; ?>
                                </span>
                            </td>
                            <td>
                                <?php echo number_format($product['total_quantity']); ?>
                            </td>
                            <td>
                                <?php echo number_format($product['available_quantity']); ?>
                            </td>
                            <td>
                                <?php if ($product['available_quantity'] <= $product['reorder_point']): ?>
                                    <span class="badge badge-error">
                                        <?php echo $product['reorder_point']; ?> ⚠️
                                    </span>
                                <?php else: ?>
                                    <?php echo $product['reorder_point']; ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($product['is_active']): ?>
                                    <span class="badge badge-success">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-gray">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button onclick="openEditModal(this)"
                                    data-product='<?php echo htmlspecialchars(json_encode($product), ENT_QUOTES, 'UTF-8'); ?>'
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

<!-- Create Product Modal -->
<div id="createModal"
    style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div
        style="background: white; border-radius: var(--radius-xl); padding: 2rem; max-width: 700px; width: 90%; max-height: 90vh; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.5rem; font-weight: 700;">Add New Product</h2>
            <button onclick="closeCreateModal()"
                style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--gray-500);">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form method="POST" action="">
            <input type="hidden" name="action" value="create">

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="sku">SKU *</label>
                    <input type="text" id="sku" name="sku" class="form-control" required placeholder="SKU-XXX-001">
                </div>

                <div class="form-group">
                    <label for="barcode">Barcode</label>
                    <input type="text" id="barcode" name="barcode" class="form-control" placeholder="1234567890123">
                </div>
            </div>

            <div class="form-group">
                <label for="name">Product Name *</label>
                <input type="text" id="name" name="name" class="form-control" required placeholder="Product name">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="2"
                    placeholder="Product description"></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id" class="form-control">
                        <option value="">Select category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>">
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="unit_of_measure">Unit of Measure *</label>
                    <select id="unit_of_measure" name="unit_of_measure" class="form-control" required>
                        <option value="piece">Piece</option>
                        <option value="box">Box</option>
                        <option value="pack">Pack</option>
                        <option value="kg">Kilogram</option>
                        <option value="liter">Liter</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="weight">Weight (kg)</label>
                    <input type="number" id="weight" name="weight" class="form-control" step="0.001"
                        placeholder="0.000">
                </div>

                <div class="form-group">
                    <label for="reorder_point">Reorder Point *</label>
                    <input type="number" id="reorder_point" name="reorder_point" class="form-control" required
                        value="10">
                </div>

                <div class="form-group">
                    <label for="reorder_quantity">Reorder Qty *</label>
                    <input type="number" id="reorder_quantity" name="reorder_quantity" class="form-control" required
                        value="50">
                </div>
            </div>

            <div class="form-group">
                <label for="abc_classification">ABC Classification *</label>
                <select id="abc_classification" name="abc_classification" class="form-control" required>
                    <option value="A">A - High Value/Fast Moving</option>
                    <option value="B">B - Medium Value/Moderate Moving</option>
                    <option value="C" selected>C - Low Value/Slow Moving</option>
                </select>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <i class="fas fa-save"></i>
                    <span>Create Product</span>
                </button>
                <button type="button" onclick="closeCreateModal()" class="btn"
                    style="flex: 1; background: var(--gray-200); color: var(--gray-700);">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Product Modal -->
<div id="editModal"
    style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div
        style="background: white; border-radius: var(--radius-xl); padding: 2rem; max-width: 700px; width: 90%; max-height: 90vh; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.5rem; font-weight: 700;">Edit Product</h2>
            <button onclick="closeEditModal()"
                style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--gray-500);">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form method="POST" action="" id="editForm">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="product_id" id="edit_product_id">

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="edit_sku">SKU *</label>
                    <input type="text" id="edit_sku" name="sku" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="edit_barcode">Barcode</label>
                    <input type="text" id="edit_barcode" name="barcode" class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label for="edit_name">Product Name *</label>
                <input type="text" id="edit_name" name="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="edit_description">Description</label>
                <textarea id="edit_description" name="description" class="form-control" rows="2"></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="edit_category_id">Category</label>
                    <select id="edit_category_id" name="category_id" class="form-control">
                        <option value="">Select category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>">
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="edit_unit_of_measure">Unit of Measure *</label>
                    <select id="edit_unit_of_measure" name="unit_of_measure" class="form-control" required>
                        <option value="piece">Piece</option>
                        <option value="box">Box</option>
                        <option value="pack">Pack</option>
                        <option value="kg">Kilogram</option>
                        <option value="liter">Liter</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="edit_weight">Weight (kg)</label>
                    <input type="number" id="edit_weight" name="weight" class="form-control" step="0.001">
                </div>

                <div class="form-group">
                    <label for="edit_reorder_point">Reorder Point *</label>
                    <input type="number" id="edit_reorder_point" name="reorder_point" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="edit_reorder_quantity">Reorder Qty *</label>
                    <input type="number" id="edit_reorder_quantity" name="reorder_quantity" class="form-control"
                        required>
                </div>
            </div>

            <div class="form-group">
                <label for="edit_abc_classification">ABC Classification *</label>
                <select id="edit_abc_classification" name="abc_classification" class="form-control" required>
                    <option value="A">A - High Value/Fast Moving</option>
                    <option value="B">B - Medium Value/Moderate Moving</option>
                    <option value="C">C - Low Value/Slow Moving</option>
                </select>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <i class="fas fa-save"></i>
                    <span>Update Product</span>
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
    function openCreateModal() {
        document.getElementById('createModal').style.display = 'flex';
    }

    function closeCreateModal() {
        document.getElementById('createModal').style.display = 'none';
    }

    function openEditModal(button) {
        try {
            const product = JSON.parse(button.getAttribute('data-product'));

            document.getElementById('edit_product_id').value = product.id;
            document.getElementById('edit_sku').value = product.sku;
            document.getElementById('edit_barcode').value = product.barcode || '';
            document.getElementById('edit_name').value = product.name;
            document.getElementById('edit_description').value = product.description || '';
            document.getElementById('edit_category_id').value = product.category_id || '';
            document.getElementById('edit_unit_of_measure').value = product.unit_of_measure;
            document.getElementById('edit_weight').value = product.weight || '';
            document.getElementById('edit_reorder_point').value = product.reorder_point;
            document.getElementById('edit_reorder_quantity').value = product.reorder_quantity;
            document.getElementById('edit_abc_classification').value = product.abc_classification;

            document.getElementById('editModal').style.display = 'flex';
        } catch (error) {
            console.error('Error opening edit modal:', error);
            alert('Error loading product data. Please try again.');
        }
    }

    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }

    document.getElementById('createModal').addEventListener('click', function (e) {
        if (e.target === this) closeCreateModal();
    });

    document.getElementById('editModal').addEventListener('click', function (e) {
        if (e.target === this) closeEditModal();
    });
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>