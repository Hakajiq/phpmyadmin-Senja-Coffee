<?php
include 'includes/config.php';

if (!isLoggedIn() || isAdmin()) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $menu_id = $_POST['menu_id'];
    $quantity = $_POST['quantity'];

    // Verify menu item exists
    $stmt = $pdo->prepare("SELECT * FROM menu WHERE id = ?");
    $stmt->execute([$menu_id]);
    $menu_item = $stmt->fetch();

    if ($menu_item) {
        addToCart($menu_id, $quantity);
        $_SESSION['success'] = "{$menu_item['name']} added to cart!";
    } else {
        $_SESSION['error'] = "Menu item not found!";
    }
}

header("Location: index.php#menu");
exit();
?>