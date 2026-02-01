<?php
// public/admin/menu.php
require_once '../../config/db.php';
require_once '../../includes/functions.php';

require_login();
require_admin();

// Handle Delete
if (isset($_POST['delete_id'])) {
    if (check_csrf_token($_POST['csrf_token'])) {
        $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
        $stmt->execute([$_POST['delete_id']]);
        $success = "Item deleted successfully.";
    } else {
        $error = "Invalid CSRF token.";
    }
}

// Fetch Items
$stmt = $pdo->query("SELECT m.*, c.name as category_name FROM menu_items m JOIN categories c ON m.category_id = c.id ORDER BY m.id DESC");
$items = $stmt->fetchAll();

include '../../includes/header.php';
?>

<div class="admin-container">
    <div class="page-header">
        <h1>Manage Menu Items</h1>
        <div>
            <a href="manage_item.php" class="btn btn-primary">Add New Item</a>
            <a href="../logout.php" class="btn btn-logout" onclick="return confirm('Are you sure you want to logout?');"
                style="margin-left: 10px;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <?php if (isset($success)): ?>
        <p class="success">
            <?= escape($success) ?>
        </p>
    <?php endif; ?>

    <table class="data-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Available</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td>
                        <?php if ($item['image']): ?>
                            <img src="/Restaurantfinal/public/uploads/<?= rawurlencode($item['image']) ?>"
                                alt="<?= escape($item['name']) ?>" class="thumb">
                        <?php else: ?>
                            <span>No Image</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?= escape($item['name']) ?>
                    </td>
                    <td>
                        <?= escape($item['category_name']) ?>
                    </td>
                    <td>$
                        <?= escape($item['price']) ?>
                    </td>
                    <td>
                        <?= $item['is_available'] ? 'Yes' : 'No' ?>
                    </td>
                    <td>
                        <a href="manage_item.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-edit">Edit</a>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                            <input type="hidden" name="delete_id" value="<?= $item['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../../includes/footer.php'; ?>