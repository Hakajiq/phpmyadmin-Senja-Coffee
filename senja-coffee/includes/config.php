<?php
session_start();

$host = 'localhost';
$dbname = 'senja_coffee';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Add to cart function
function addToCart($menu_id, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$menu_id])) {
        $_SESSION['cart'][$menu_id] += $quantity;
    } else {
        $_SESSION['cart'][$menu_id] = $quantity;
    }
}

// Get cart items
function getCartItems($pdo) {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return [];
    }

    $placeholders = str_repeat('?,', count($_SESSION['cart']) - 1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM menu WHERE id IN ($placeholders)");
    $stmt->execute(array_keys($_SESSION['cart']));
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($items as &$item) {
        $item['quantity'] = $_SESSION['cart'][$item['id']];
    }

    return $items;
}

// Get cart total
function getCartTotal($pdo) {
    $cartItems = getCartItems($pdo);
    $total = 0;

    foreach ($cartItems as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    return $total;
}
?>