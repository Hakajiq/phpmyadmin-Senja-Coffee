<?php
include '../includes/config.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: ../login.php");
    exit();
}

// Get statistics
$users_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$menu_count = $pdo->query("SELECT COUNT(*) FROM menu")->fetchColumn();
$orders_count = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$revenue = $pdo->query("SELECT SUM(total_price) FROM orders WHERE status = 'completed'")->fetchColumn();
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();

// Get recent orders
$recent_orders = $pdo->query("
    SELECT o.*, u.username 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.order_date DESC 
    LIMIT 5
")->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Admin Dashboard</h2>
    <div class="text-muted">Welcome, <?php echo $_SESSION['username']; ?>!</div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-2">
        <div class="card text-white bg-primary">
            <div class="card-body text-center">
                <h5 class="card-title">Customers</h5>
                <h2><?php echo $users_count; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-white bg-success">
            <div class="card-body text-center">
                <h5 class="card-title">Menu Items</h5>
                <h2><?php echo $menu_count; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-white bg-warning">
            <div class="card-body text-center">
                <h5 class="card-title">Total Orders</h5>
                <h2><?php echo $orders_count; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-white bg-info">
            <div class="card-body text-center">
                <h5 class="card-title">Revenue</h5>
                <h2>$<?php echo $revenue ? number_format($revenue, 2) : '0.00'; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-white bg-danger">
            <div class="card-body text-center">
                <h5 class="card-title">Pending</h5>
                <h2><?php echo $pending_orders; ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-flex gap-2">
                    <a href="menu.php" class="btn btn-primary">
                        📝 Manage Menu
                    </a>
                    <a href="orders.php" class="btn btn-success">
                        📦 Manage Orders
                    </a>
                    <a href="../index.php" class="btn btn-info">
                        🏠 View Website
                    </a>
                    <a href="../logout.php" class="btn btn-secondary">
                        🚪 Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Orders</h5>
                <a href="orders.php" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                <?php if (empty($recent_orders)): ?>
                    <div class="alert alert-info">No orders found.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_orders as $order): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo $order['username']; ?></td>
                                    <td>$<?php echo $order['total_price']; ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            switch($order['status']) {
                                                case 'pending': echo 'warning'; break;
                                                case 'preparing': echo 'info'; break;
                                                case 'ready': echo 'primary'; break;
                                                case 'completed': echo 'success'; break;
                                            }
                                        ?>"><?php echo ucfirst($order['status']); ?></span>
                                    </td>
                                    <td><?php echo date('M j, g:i A', strtotime($order['order_date'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Stats</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Today's Orders:</strong> 
                    <?php 
                    $today_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE DATE(order_date) = CURDATE()")->fetchColumn();
                    echo $today_orders;
                    ?>
                </div>
                <div class="mb-3">
                    <strong>This Week's Revenue:</strong> 
                    $<?php 
                    $week_revenue = $pdo->query("SELECT SUM(total_price) FROM orders WHERE YEARWEEK(order_date) = YEARWEEK(NOW()) AND status = 'completed'")->fetchColumn();
                    echo $week_revenue ? number_format($week_revenue, 2) : '0.00';
                    ?>
                </div>
                <div class="mb-3">
                    <strong>Average Order Value:</strong> 
                    $<?php 
                    $avg_order = $pdo->query("SELECT AVG(total_price) FROM orders WHERE status = 'completed'")->fetchColumn();
                    echo $avg_order ? number_format($avg_order, 2) : '0.00';
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>