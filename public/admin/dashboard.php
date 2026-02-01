<?php
// public/admin/dashboard.php
require_once '../../config/db.php';
require_once '../../includes/functions.php';

require_login();
require_admin();

// Fetch quick stats safely
try {
    $userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $orderCount = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $itemCount = $pdo->query("SELECT COUNT(*) FROM menu_items")->fetchColumn();
    $revenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status = 'completed'")->fetchColumn() ?: 0.00;
} catch (PDOException $e) {
    // If tables don't exist yet, default to zero
    $userCount = $orderCount = $itemCount = 0;
    $revenue = 0.00;
    // Optional: Log the error or show a warning
    $warning = "Some database tables are missing. Please run the database setup.";
}

include '../../includes/header.php';
?>

<div class="admin-dashboard">
    <h1>Admin Dashboard</h1>

    <?php if (isset($warning)): ?>
        <p class="error"
            style="background: #fdf2f2; border: 1px solid #f8b4b4; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?= escape($warning) ?>
        </p>
    <?php endif; ?>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Users</h3>
            <p>
                <?= $userCount ?>
            </p>
        </div>
        <div class="stat-card">
            <h3>Total Orders</h3>
            <p>
                <?= $orderCount ?>
            </p>
        </div>
        <div class="stat-card">
            <h3>Menu Items</h3>
            <p>
                <?= $itemCount ?>
            </p>
        </div>
        <div class="stat-card">
            <h3>Total Revenue</h3>
            <p>$
                <?= number_format($revenue, 2) ?>
            </p>
        </div>
    </div>

    <div class="admin-actions">
        <a href="menu.php" class="btn">Manage Menu</a>
        <a href="orders.php" class="btn">Manage Orders</a>
        <a href="manage_users.php" class="btn">Manage Users</a>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>