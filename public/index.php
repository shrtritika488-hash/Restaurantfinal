<?php
// public/index.php
require_once '../config/db.php';
require_once '../includes/functions.php';

// Search & Filter Logic
$whereClause = "WHERE is_available = 1";
$params = [];

if (!empty($_GET['q'])) {
    $whereClause .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%{$_GET['q']}%";
    $params[] = "%{$_GET['q']}%";
}

if (!empty($_GET['category'])) {
    $whereClause .= " AND category_id = ?";
    $params[] = $_GET['category'];
}

// Fetch Categories for Sidebar
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

// Fetch Items
$stmt = $pdo->prepare("SELECT * FROM menu_items $whereClause ORDER BY category_id, name");
$stmt->execute($params);
$items = $stmt->fetchAll();

include '../includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Welcome to Gourmet Haven</h1>
        <p>Experience the finest coffee and pastries in town.</p>
        <a href="#menu" class="btn">View Menu</a>
    </div>
</section>

<div class="menu-page" id="menu">
    <aside class="sidebar">
        <h3>Filters</h3>
        <form action="" method="GET">
            <div class="filter-group">
                <input type="text" name="q" placeholder="Search menu..." value="<?= escape($_GET['q'] ?? '') ?>">
            </div>

            <div class="filter-group">
                <label>Category</label>
                <select name="category" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'selected' : '' ?>>
                            <?= escape($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-block">Apply Filters</button>
            <a href="index.php" class="btn btn-secondary btn-block">Reset</a>
        </form>
    </aside>

    <section class="menu-grid">
        <?php if (count($items) === 0): ?>
            <p>No items found matching your criteria.</p>
        <?php else: ?>
            <?php foreach ($items as $item): ?>
                <div class="menu-item">
                    <div class="item-image"
                        style="background-image: url('../public/uploads/<?= rawurlencode($item['image'] ?? 'default.jpg') ?>');">
                    </div>
                    <div class="item-content">
                        <div class="item-header">
                            <h3>
                                <?= escape($item['name']) ?>
                            </h3>
                            <span class="price">$
                                <?= escape($item['price']) ?>
                            </span>
                        </div>
                        <p class="desc">
                            <?= escape($item['description']) ?>
                        </p>
                        <button class="btn btn-sm btn-add-cart" data-id="<?= $item['id'] ?>"
                            data-name="<?= escape($item['name']) ?>" data-price="<?= $item['price'] ?>">
                            Add to Cart
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>

<?php include '../includes/footer.php'; ?>