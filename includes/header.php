<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// AUTO-DETECT ASSETS PATH
// We check if we can find the assets folder relative to this file
// includes/header.php is inside 'includes'
// So assets should be at ../assets

$pathToAssets = '../assets'; // Default assumption (peer to includes)
$basePath = '../'; // Default root

// If this file is included from public/index.php, then __DIR__ is still .../includes
// But we need the web path.
// Let's use a simpler trick: finding the Web Root relative to the Current Script.

$scriptDir = dirname($_SERVER['SCRIPT_NAME']); // e.g., /Restaurantfinal/public
$scriptDir = str_replace('\\', '/', $scriptDir);

// Determine depth to go back to root (where assets folder lives)
// If we are in /public, we need '..'
// If we are in /public/admin, we need '../..'

if (strpos($scriptDir, '/public/admin') !== false) {
    $assets_url = '../../assets';
    $home_url = '../';
} elseif (strpos($scriptDir, '/public') !== false) {
    $assets_url = '../assets';
    $home_url = './';
} else {
    // Root or unexpected
    $assets_url = 'assets';
    $home_url = 'public/';
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gourmet Haven</title>
    <!-- DEBUG: ScriptDir: <?= $scriptDir ?> -->
    <!-- DEBUG: AssetsUrl: <?= $assets_url ?> -->

    <link rel="stylesheet" href="<?= $assets_url ?>/style.css?v=<?= time() ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Pass variables to JS -->
    <script>
        const SITE_URL = "<?= $home_url ?>";
        const AJAX_URL = "<?= $home_url ?>cart_ajax.php";
    </script>
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a href="<?= $home_url ?>index.php" class="logo">Gourmet Haven</a>
            <ul class="nav-links">
                <li><a href="<?= $home_url ?>index.php"><i class="fas fa-home"></i> Home</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if (is_admin_or_super()): ?>
                        <li><a href="<?= $home_url ?>admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                        </li>
                        <li><a href="<?= $home_url ?>admin/menu.php"><i class="fas fa-utensils"></i> Menu</a></li>
                        <li><a href="<?= $home_url ?>admin/manage_users.php"><i class="fas fa-users"></i> Users</a></li>
                    <?php else: ?>
                        <li><a href="<?= $home_url ?>my_orders.php"><i class="fas fa-receipt"></i> Orders</a></li>
                    <?php endif; ?>
                    <li class="cart-icon">
                        <a href="<?= $home_url ?>cart.php">
                            <i class="fas fa-shopping-cart"></i> <span
                                id="cart-count"><?= isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0 ?></span>
                        </a>
                    </li>
                    <li><a href="<?= $home_url ?>logout.php" class="btn-icon btn-logout" title="Logout"
                            onclick="return confirm('Are you sure you want to logout?');"><i
                                class="fas fa-sign-out-alt"></i></a></li>
                <?php else: ?>
                    <li><a href="<?= $home_url ?>login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    <li><a href="<?= $home_url ?>register.php"><i class="fas fa-user-plus"></i> Register</a></li>
                    <li class="cart-icon">
                        <a href="<?= $home_url ?>cart.php">
                            <i class="fas fa-shopping-cart"></i> <span
                                id="cart-count"><?= isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0 ?></span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <main class="container">