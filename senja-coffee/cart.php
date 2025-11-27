<?php
include 'includes/config.php';

if (!isLoggedIn() || isAdmin()) {
    header("Location: login.php");
    exit();
}

$cartItems = getCartItems($pdo);
$cartTotal = getCartTotal($pdo);

// Process order
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    if (!empty($cartItems)) {
        try {
            $pdo->beginTransaction();
            
            // Create order
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price, status, notes) VALUES (?, ?, 'pending', ?)");
            $stmt->execute([$_SESSION['user_id'], $cartTotal, $_POST['notes']]);
            $order_id = $pdo->lastInsertId();
            
            // Add order items
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, menu_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($cartItems as $item) {
                $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
            }
            
            $pdo->commit();
            
            // Clear cart
            unset($_SESSION['cart']);
            
            $_SESSION['success'] = "Order placed successfully!";
            header("Location: dashboard.php");
            exit();
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $_SESSION['error'] = "Error placing order: " . $e->getMessage();
        }
    }
}

// Remove item from cart
if (isset($_GET['remove'])) {
    $menu_id = $_GET['remove'];
    if (isset($_SESSION['cart'][$menu_id])) {
        unset($_SESSION['cart'][$menu_id]);
        $_SESSION['success'] = "Item removed from cart!";
        header("Location: cart.php");
        exit();
    }
}

// Update cart quantities
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $menu_id => $quantity) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$menu_id]);
        } else {
            $_SESSION['cart'][$menu_id] = $quantity;
        }
    }
    $_SESSION['success'] = "Cart updated!";
    header("Location: cart.php");
    exit();
}

// SAME COFFEE IMAGE FOR ALL ITEMS
$coffeeImage = 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=200&h=150&fit=crop';
?>

<?php include 'includes/header.php'; ?>

<h2>🛒 Your Shopping Cart</h2>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<?php if (empty($cartItems)): ?>
    <div class="alert alert-info text-center">
        <h4>Your cart is empty</h4>
        <p>Start adding some delicious coffee to your cart!</p>
        <a href="index.php#menu" class="btn btn-primary btn-lg">Browse Menu</a>
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Cart Items (<?php echo array_sum($_SESSION['cart']); ?> items)</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <?php foreach($cartItems as $item): ?>
                        <div class="card mb-3 border-0 shadow-sm">
                            <div class="row g-0">
                                <div class="col-md-3">
                                    <img src="<?php echo $coffeeImage; ?>" 
                                         class="img-fluid rounded" 
                                         alt="<?php echo $item['name']; ?>" 
                                         style="height: 120px; width: 100%; object-fit: cover;">
                                </div>
                                <div class="col-md-9">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-4">
                                                <h6 class="card-title mb-1"><?php echo $item['name']; ?></h6>
                                                <small class="text-muted"><?php echo $item['description']; ?></small>
                                                <div class="mt-2">
                                                    <strong class="text-success">$<?php echo $item['price']; ?> each</strong>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="number" 
                                                       name="quantities[<?php echo $item['id']; ?>]" 
                                                       value="<?php echo $item['quantity']; ?>" 
                                                       min="1" max="10" 
                                                       class="form-control form-control-sm">
                                            </div>
                                            <div class="col-md-3">
                                                <strong class="h6">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></strong>
                                            </div>
                                            <div class="col-md-3">
                                                <a href="cart.php?remove=<?php echo $item['id']; ?>" 
                                                   class="btn btn-danger btn-sm" 
                                                   onclick="return confirm('Remove <?php echo $item['name']; ?> from cart?')">
                                                    🗑️ Remove
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <div class="d-flex justify-content-between mt-4">
                            <a href="index.php#menu" class="btn btn-secondary">
                                ← Continue Shopping
                            </a>
                            <button type="submit" name="update_cart" class="btn btn-warning">
                                🔄 Update Cart
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">💰 Order Summary</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="text-center mb-3">
                            <h3 class="text-success">$<?php echo number_format($cartTotal, 2); ?></h3>
                            <p class="text-muted">Total for <?php echo array_sum($_SESSION['cart']); ?> items</p>
                        </div>
                        <div class="mb-3">
                            <label for="notes" class="form-label">📝 Special Instructions</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" 
                                      placeholder="Any special requests (extra hot, no sugar, etc.)..."></textarea>
                        </div>
                        <button type="submit" name="place_order" class="btn btn-success btn-lg w-100 py-3">
                            ✅ Place Order - $<?php echo number_format($cartTotal, 2); ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>