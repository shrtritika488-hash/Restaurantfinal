<?php
// public/cart_ajax.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// Error handling to prevent HTML error output breaking JSON
ini_set('display_errors', 0);
error_reporting(E_ALL);

try {
    $action = $_POST['action'] ?? $_GET['action'] ?? '';

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if ($action === 'add') {
        $id = $_POST['id'] ?? null;
        $name = $_POST['name'] ?? 'Unknown Item';
        $price = $_POST['price'] ?? 0;

        if ($id) {
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['quantity']++;
            } else {
                $_SESSION['cart'][$id] = [
                    'name' => $name,
                    'price' => $price,
                    'quantity' => 1
                ];
            }
        }

        echo json_encode([
            'status' => 'success',
            'count' => array_sum(array_column($_SESSION['cart'], 'quantity')),
            'message' => 'Item added to cart!'
        ]);
        exit;
    }

    if ($action === 'count') {
        echo json_encode([
            'count' => array_sum(array_column($_SESSION['cart'], 'quantity'))
        ]);
        exit;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>