<?php
include '../includes/config.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: ../login.php");
    exit();
}

// Update order status
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $order_id]);
    
    $_SESSION['success'] = "Order status updated successfully!";
    header("Location: orders.php");
    exit();
}

// Get filter parameters
$status_filter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$query = "
    SELECT o.*, u.username, u.email,
           GROUP_CONCAT(CONCAT(oi.quantity, 'x ', m.name) SEPARATOR ', ') as items
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    LEFT JOIN order_items oi ON o.id = oi.order_id 
    LEFT JOIN menu m ON oi.menu_id = m.id 
";

$where_clauses = [];
$params = [];

if ($status_filter) {
    $where_clauses[] = "o.status = ?";
    $params[] = $status_filter;
}

if ($search) {
    $where_clauses[] = "(u.username LIKE ? OR u.email LIKE ? OR o.id LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($where_clauses)) {
    $query .= " WHERE " . implode(" AND ", $where_clauses);
}

$query .= " GROUP BY o.id ORDER BY o.order_date DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Get status counts for filter
$status_counts = $pdo->query("
    SELECT status, COUNT(*) as count 
    FROM orders 
    GROUP BY status
")->fetchAll(PDO::FETCH_KEY_PAIR);
?>

<?php include '../includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Orders Management</h2>
    <a href="index.php" class="btn btn-secondary">← Back to Dashboard</a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Filters</h5>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="status" class="form-label">Status Filter</label>
                <select class="form-control" id="status" name="status" onchange="this.form.submit()">
                    <option value="">All Orders (<?php echo array_sum($status_counts); ?>)</option>
                    <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>
                        Pending (<?php echo $status_counts['pending'] ?? 0; ?>)
                    </option>
                    <option value="preparing" <?php echo $status_filter == 'preparing' ? 'selected' : ''; ?>>
                        Preparing (<?php echo $status_counts['preparing'] ?? 0; ?>)
                    </option>
                    <option value="ready" <?php echo $status_filter == 'ready' ? 'selected' : ''; ?>>
                        Ready (<?php echo $status_counts['ready'] ?? 0; ?>)
                    </option>
                    <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>
                        Completed (<?php echo $status_counts['completed'] ?? 0; ?>)
                    </option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="search" class="form-label">Search</label>
                <input type="text" class="form-control" id="search" name="search" 
                       placeholder="Search by customer name, email, or order ID..." 
                       value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary">Search</button>
                    <a href="orders.php" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Orders Table -->
<div class="card">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">
            Orders List 
            <?php if ($status_filter): ?>
                - <?php echo ucfirst($status_filter); ?> (<?php echo count($orders); ?>)
            <?php else: ?>
                - All Orders (<?php echo count($orders); ?>)
            <?php endif; ?>
        </h5>
    </div>
    <div class="card-body">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <?php if (empty($orders)): ?>
            <div class="alert alert-info text-center">
                <h5>No orders found</h5>
                <p>There are no orders matching your criteria.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orders as $order): ?>
                        <tr>
                            <td><strong>#<?php echo $order['id']; ?></strong></td>
                            <td>
                                <div><strong><?php echo $order['username']; ?></strong></div>
                                <small class="text-muted"><?php echo $order['email']; ?></small>
                            </td>
                            <td><?php echo $order['items']; ?></td>
                            <td><strong>$<?php echo $order['total_price']; ?></strong></td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="preparing" <?php echo $order['status'] == 'preparing' ? 'selected' : ''; ?>>Preparing</option>
                                        <option value="ready" <?php echo $order['status'] == 'ready' ? 'selected' : ''; ?>>Ready</option>
                                        <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                            </td>
                            <td><?php echo date('M j, Y g:i A', strtotime($order['order_date'])); ?></td>
                            <td>
                                <?php if ($order['notes']): ?>
                                    <span title="<?php echo htmlspecialchars($order['notes']); ?>">📝</span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-info btn-sm" 
                                        onclick="alert('Order Details:\\n\\nCustomer: <?php echo $order['username']; ?>\\nItems: <?php echo $order['items']; ?>\\nTotal: $<?php echo $order['total_price']; ?>\\nNotes: <?php echo $order['notes'] ?: 'None'; ?>')">
                                    View
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>