<?php
// public/cart.php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle Cart Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $id = $_POST['item_id'];

        switch ($_POST['action']) {
            case 'increase':
                if (isset($_SESSION['cart'][$id])) {
                    $_SESSION['cart'][$id]['quantity']++;
                }
                break;
            case 'decrease':
                if (isset($_SESSION['cart'][$id])) {
                    $_SESSION['cart'][$id]['quantity']--;
                    if ($_SESSION['cart'][$id]['quantity'] <= 0) {
                        unset($_SESSION['cart'][$id]);
                    }
                }
                break;
            case 'remove':
                if (isset($_SESSION['cart'][$id])) {
                    unset($_SESSION['cart'][$id]);
                }
                break;
        }

        // Redirect to avoid form resubmission
        header("Location: cart.php");
        exit;
    }
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

include '../includes/header.php';
?>

<div class="container">
    <h1>Your Cart</h1>

    <?php if (empty($cart)): ?>
        <p>Your cart is empty. <a href="index.php">Browse Menu</a></p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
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
                            <div style="display: flex; gap: 10px; align-items: center;">
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="item_id" value="<?= $id ?>">
                                    <input type="hidden" name="action" value="decrease">
                                    <button type="submit" class="btn btn-sm btn-secondary">-</button>
                                </form>
                                <span>
                                    <?= $item['quantity'] ?>
                                </span>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="item_id" value="<?= $id ?>">
                                    <input type="hidden" name="action" value="increase">
                                    <button type="submit" class="btn btn-sm btn-secondary">+</button>
                                </form>
                            </div>
                        </td>
                        <td>$
                            <?= number_format($item['price'] * $item['quantity'], 2) ?>
                        </td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="item_id" value="<?= $id ?>">
                                <input type="hidden" name="action" value="remove">
                                <button type="submit" class="btn btn-sm"
                                    style="background: #e74c3c; color: white;">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="margin-top: 30px; text-align: right;">
            <h3>Total: $
                <?= number_format($total, 2) ?>
            </h3>
            <div style="margin-top: 20px;">
                <a href="index.php" class="btn btn-secondary">Continue Shopping</a>
                <a href="checkout.php" class="btn">Proceed to Checkout</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>