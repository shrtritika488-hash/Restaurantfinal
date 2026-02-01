<?php
// public/checkout.php
require_once '../config/db.php';
require_once '../includes/functions.php';

// Force Login for checkout
if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    redirect('login.php');
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    if (check_csrf_token($_POST['csrf_token'])) {
        if (empty($cart)) {
            $error = "Your cart is empty.";
        } else {
            try {
                $pdo->beginTransaction();

                // Create Order
                $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'pending')");
                $stmt->execute([$_SESSION['user_id'], $total]);
                $orderId = $pdo->lastInsertId();

                // Create Order Items
                $stmtItems = $pdo->prepare("INSERT INTO order_items (order_id, item_id, quantity, price) VALUES (?, ?, ?, ?)");
                foreach ($cart as $id => $item) {
                    $stmtItems->execute([$orderId, $id, $item['quantity'], $item['price']]);
                }

                $pdo->commit();

                // Clear Cart
                unset($_SESSION['cart']);
                $success = "Order placed successfully! Order ID: #" . $orderId;
                $cart = [];
                $total = 0;

            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Failed to place order: " . $e->getMessage();
            }
        }
    } else {
        $error = "Invalid CSRF token.";
    }
}

include '../includes/header.php';
?>

<div class="container ">
    <h1>Checkout</h1>

    <?php if (isset($success)): ?>
        <div class="success">
            <?= escape($success) ?>
            <br>
            <a href="index.php" class="btn btn-sm">Back to Menu</a>
        </div>
    <?php endif; ?>

    <?php if (!empty($cart)): ?>
        <div class="cart-table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $id => $item): ?>
                        <tr>
                            <td>
                                <?= escape($item['name']) ?>
                            </td>
                            <td>$
                                <?= escape($item['price']) ?>
                            </td>
                            <td>
                                <?= $item['quantity'] ?>
                            </td>
                            <td>$
                                <?= number_format($item['price'] * $item['quantity'], 2) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="cart-summary">
                <p>Total Amount: $
                    <?= number_format($total, 2) ?>
                </p>
                <form method="POST" style="margin-top: 20px;">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    <button type="submit" name="place_order" class="btn">Place Order</button>
                    <a href="index.php" class="btn btn-secondary">Continue Shopping</a>
                </form>
            </div>
        </div>
    <?php elseif (!isset($success)): ?>
        <p>Your cart is empty. <a href="index.php">Go to Menu</a></p>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>