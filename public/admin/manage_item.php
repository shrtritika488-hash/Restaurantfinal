<?php
// public/admin/manage_item.php
require_once '../../config/db.php';
require_once '../../includes/functions.php';

require_login();
require_admin();

$id = $_GET['id'] ?? null;
$item = [
    'category_id' => '',
    'name' => '',
    'description' => '',
    'price' => '',
    'image' => '',
    'is_available' => 1
];
$title = "Add New Item";

// Fetch existing item if editing
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    if (!$item) {
        redirect('menu.php');
    }
    $title = "Edit Item";
}

// Fetch categories
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf_token($_POST['csrf_token'])) {
        $error = "Invalid CSRF token.";
    } else {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = $_POST['price'];
        $category_id = $_POST['category_id'];
        $is_available = isset($_POST['is_available']) ? 1 : 0;

        $imageName = $item['image']; // Keep existing image by default

        // Handle Image Upload
        if (!empty($_FILES['image']['name'])) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['image']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if (in_array($ext, $allowed)) {
                $newName = uniqid() . '.' . $ext;
                $dest = '../../public/uploads/' . $newName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                    $imageName = $newName;
                } else {
                    $error = "Failed to upload image.";
                }
            } else {
                $error = "Invalid file type. Only JPG, PNG, GIF allowed.";
            }
        }

        if (!$error) {
            if ($id) {
                // Update
                $stmt = $pdo->prepare("UPDATE menu_items SET category_id=?, name=?, description=?, price=?, image=?, is_available=? WHERE id=?");
                $stmt->execute([$category_id, $name, $description, $price, $imageName, $is_available, $id]);
            } else {
                // Insert
                $stmt = $pdo->prepare("INSERT INTO menu_items (category_id, name, description, price, image, is_available) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$category_id, $name, $description, $price, $imageName, $is_available]);
            }
            redirect('menu.php');
        }
    }
}

include '../../includes/header.php';
?>

<div class="form-container">
    <h2>
        <?= $title ?>
    </h2>
    <?php if ($error): ?>
        <p class="error">
            <?= escape($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="<?= escape($item['name']) ?>" required>
        </div>

        <div class="form-group">
            <label>Category</label>
            <select name="category_id" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $item['category_id'] ? 'selected' : '' ?>>
                        <?= escape($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" required><?= escape($item['description']) ?></textarea>
        </div>

        <div class="form-group">
            <label>Price ($)</label>
            <input type="number" step="0.01" name="price" value="<?= escape($item['price']) ?>" required>
        </div>

        <div class="form-group">
            <label>Image</label>
            <input type="file" name="image">
            <?php if ($item['image']): ?>
                <p>Current: <img src="/Restaurantfinal/public/uploads/<?= rawurlencode($item['image']) ?>" width="50"></p>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="is_available" <?= $item['is_available'] ? 'checked' : '' ?>>
                Available for Order
            </label>
        </div>

        <button type="submit" class="btn">
            <?= $id ? 'Update Item' : 'Add Item' ?>
        </button>
        <a href="menu.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>