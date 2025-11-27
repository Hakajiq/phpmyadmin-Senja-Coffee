<?php 
include 'includes/config.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

if (isAdmin()) {
    header("Location: admin/index.php");
    exit();
}

// Get user orders with items
$stmt = $pdo->prepare("
    SELECT o.*, 
           GROUP_CONCAT(CONCAT(oi.quantity, 'x ', m.name) SEPARATOR ', ') as items
    FROM orders o 
    LEFT JOIN order_items oi ON o.id = oi.order_id 
    LEFT JOIN menu m ON oi.menu_id = m.id 
    WHERE o.user_id = ? 
    GROUP BY o.id 
    ORDER BY o.order_date DESC
");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
<p>This is your personal dashboard at Senja Coffee.</p>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body text-center">
                <h5>Your Cart</h5>
                <?php
                $cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
                ?>
                <h2><?php echo $cartCount; ?> items</h2>
                <a href="cart.php" class="btn btn-light">View Cart</a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <h4>Your Order History</h4>
        <?php if (empty($orders)): ?>
            <div class="alert alert-info">
                <p>You haven't placed any orders yet.</p>
                <a href="index.php#menu" class="btn btn-primary">Browse Menu</a>
            </div>
        <?php else: ?>
            <?php foreach($orders as $order): ?>
            <div class="card mb-3 order-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Order #<?php echo $order['id']; ?></strong>
                        <span class="badge bg-<?php 
                            switch($order['status']) {
                                case 'pending': echo 'warning'; break;
                                case 'preparing': echo 'info'; break;
                                case 'ready': echo 'primary'; break;
                                case 'completed': echo 'success'; break;
                            }
                        ?> ms-2"><?php echo ucfirst($order['status']); ?></span>
                    </div>
                    <div>
                        <strong>$<?php echo $order['total_price']; ?></strong>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <p><strong>Items:</strong> <?php echo $order['items']; ?></p>
                            <?php if ($order['notes']): ?>
                                <p><strong>Notes:</strong> <?php echo $order['notes']; ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4 text-end">
                            <p class="text-muted"><?php echo date('M j, Y g:i A', strtotime($order['order_date'])); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>