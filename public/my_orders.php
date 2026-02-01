<?php
// public/my_orders.php
require_once '../config/db.php';
require_once '../includes/functions.php';

require_login();

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="container">
    <h1>My Orders</h1>
    <?php if (empty($orders)): ?>
        <p>You haven't placed any orders yet.</p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#
                            <?= $order['id'] ?>
                        </td>
                        <td>
                            <?= $order['created_at'] ?>
                        </td>
                        <td>$
                            <?= escape($order['total_amount']) ?>
                        </td>
                        <td>
                            <?= ucfirst($order['status']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>