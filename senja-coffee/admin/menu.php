<?php
include '../includes/config.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: ../login.php");
    exit();
}

// Add new menu item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_menu'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    
    $stmt = $pdo->prepare("INSERT INTO menu (name, description, price, category) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $description, $price, $category]);
    
    $_SESSION['success'] = "Menu item added successfully!";
    header("Location: menu.php");
    exit();
}

// Delete menu item
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM menu WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    
    $_SESSION['success'] = "Menu item deleted successfully!";
    header("Location: menu.php");
    exit();
}

// Get all menu items
$menuItems = $pdo->query("SELECT * FROM menu ORDER BY category, name")->fetchAll();

// Get categories for filter
$categories = $pdo->query("SELECT DISTINCT category FROM menu ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
?>

<?php include '../includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Menu Management</h2>
    <a href="index.php" class="btn btn-secondary">← Back to Dashboard</a>
</div>

<div class="row">
    <!-- Add Menu Form -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Add New Menu Item</h5>
            </div>
            <div class="card-body">
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label for="name" class="form-label">Item Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price ($)</label>
                        <input type="number" step="0.01" class="form-control" id="price" name="price" required>
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <select class="form-control" id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Coffee">Hot Coffee</option>
                            <option value="Cold Coffee">Cold Coffee</option>
                            <option value="Tea">Tea</option>
                            <option value="Pastry">Pastry</option>
                        </select>
                    </div>
                    <button type="submit" name="add_menu" class="btn btn-primary w-100">Add Menu Item</button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Menu Items List -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Current Menu Items (<?php echo count($menuItems); ?>)</h5>
            </div>
            <div class="card-body">
                <?php if (empty($menuItems)): ?>
                    <div class="alert alert-info">No menu items found. Add your first item!</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Price</th>
                                    <th>Category</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($menuItems as $item): ?>
                                <tr>
                                    <td><strong><?php echo $item['name']; ?></strong></td>
                                    <td><?php echo $item['description']; ?></td>
                                    <td>$<?php echo $item['price']; ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            switch($item['category']) {
                                                case 'Coffee': echo 'primary'; break;
                                                case 'Cold Coffee': echo 'info'; break;
                                                case 'Tea': echo 'success'; break;
                                                default: echo 'secondary';
                                            }
                                        ?>"><?php echo $item['category']; ?></span>
                                    </td>
                                    <td>
                                        <a href="menu.php?delete=<?php echo $item['id']; ?>" 
                                           class="btn btn-danger btn-sm" 
                                           onclick="return confirm('Are you sure you want to delete <?php echo $item['name']; ?>?')">
                                            Delete
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>