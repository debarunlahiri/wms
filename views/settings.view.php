<?php include __DIR__ . '/partials/header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Settings</h1>
        <p class="page-subtitle">Manage your account and system preferences</p>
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

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    <!-- Left Column -->
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <!-- Profile Information -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Profile Information</h3>
            </div>

            <form method="POST" action="">
                <input type="hidden" name="action" value="update_profile">

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" class="form-control"
                        value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                    <small style="color: var(--gray-500); font-size: 0.875rem;">Username cannot be changed</small>
                </div>

                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" class="form-control"
                        value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" class="form-control"
                        value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" id="phone" name="phone" class="form-control"
                        value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="+91 1234567890">
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <input type="text" id="role" class="form-control"
                        value="<?php echo htmlspecialchars($user['role_name']); ?>" disabled>
                    <small style="color: var(--gray-500); font-size: 0.875rem;">Contact administrator to change
                        role</small>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    <span>Update Profile</span>
                </button>
            </form>
        </div>

        <!-- Change Password -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Change Password</h3>
            </div>

            <form method="POST" action="">
                <input type="hidden" name="action" value="change_password">

                <div class="form-group">
                    <label for="current_password">Current Password *</label>
                    <input type="password" id="current_password" name="current_password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="new_password">New Password *</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" required
                        minlength="6">
                    <small style="color: var(--gray-500); font-size: 0.875rem;">Minimum 6 characters</small>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm New Password *</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required
                        minlength="6">
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-key"></i>
                    <span>Change Password</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Right Column -->
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <!-- Account Summary -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Account Summary</h3>
            </div>

            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <div style="padding: 0.75rem; background: var(--gray-50); border-radius: var(--radius-md);">
                    <div style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">Member Since</div>
                    <div style="font-weight: 600; color: var(--gray-900);">
                        <?php echo Utils::formatDate($user['created_at'], 'M d, Y'); ?>
                    </div>
                </div>

                <div style="padding: 0.75rem; background: var(--gray-50); border-radius: var(--radius-md);">
                    <div style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">Last Login</div>
                    <div style="font-weight: 600; color: var(--gray-900);">
                        <?php echo $user['last_login'] ? Utils::formatDate($user['last_login'], 'M d, Y H:i') : 'Never'; ?>
                    </div>
                </div>

                <div style="padding: 0.75rem; background: var(--gray-50); border-radius: var(--radius-md);">
                    <div style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">Account Status
                    </div>
                    <div>
                        <?php if ($user['is_active']): ?>
                            <span class="badge badge-success">Active</span>
                        <?php else: ?>
                            <span class="badge badge-error">Inactive</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Information -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">System Information</h3>
            </div>

            <div style="display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.875rem;">
                <div
                    style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid var(--gray-200);">
                    <span style="color: var(--gray-600);">Version</span>
                    <strong>
                        <?php echo APP_VERSION; ?>
                    </strong>
                </div>

                <div
                    style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid var(--gray-200);">
                    <span style="color: var(--gray-600);">Active Users</span>
                    <strong>
                        <?php echo $stats['total_users']; ?>
                    </strong>
                </div>

                <div
                    style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid var(--gray-200);">
                    <span style="color: var(--gray-600);">Warehouses</span>
                    <strong>
                        <?php echo $stats['total_warehouses']; ?>
                    </strong>
                </div>

                <div
                    style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid var(--gray-200);">
                    <span style="color: var(--gray-600);">Products</span>
                    <strong>
                        <?php echo $stats['total_products']; ?>
                    </strong>
                </div>

                <div style="display: flex; justify-content: space-between; padding: 0.5rem 0;">
                    <span style="color: var(--gray-600);">Inventory Items</span>
                    <strong>
                        <?php echo number_format($stats['total_inventory_value']); ?>
                    </strong>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Quick Actions</h3>
            </div>

            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="<?php echo BASE_PATH; ?>/dashboard.php" class="btn"
                    style="width: 100%; background: var(--gray-100); color: var(--gray-700); justify-content: flex-start;">
                    <i class="fas fa-home"></i>
                    <span>Go to Dashboard</span>
                </a>

                <?php if ($auth->hasPermission('reports.view')): ?>
                    <a href="<?php echo BASE_PATH; ?>/reports.php" class="btn"
                        style="width: 100%; background: var(--gray-100); color: var(--gray-700); justify-content: flex-start;">
                        <i class="fas fa-chart-bar"></i>
                        <span>View Reports</span>
                    </a>
                <?php endif; ?>

                <a href="<?php echo BASE_PATH; ?>/logout.php" class="btn"
                    style="width: 100%; background: var(--error-100); color: var(--error-700); justify-content: flex-start;">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>