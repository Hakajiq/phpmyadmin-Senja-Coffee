<?php include 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section text-center text-white py-5">
    <div class="container">
        <h1 class="display-4">Welcome to Senja Coffee</h1>
        <p class="lead">Experience the perfect blend of tradition and innovation in every cup</p>
        <a href="#menu" class="btn btn-light btn-lg">View Our Menu</a>
        <?php if (!isLoggedIn()): ?>
            <a href="register.php" class="btn btn-outline-light btn-lg ms-2">Join Now</a>
        <?php endif; ?>
    </div>
</section>

<!-- About Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="text-primary">Our Coffee Story</h2>
                <p class="lead">At Senja Coffee, we believe every cup tells a story.</p>
                <p>Founded with passion for quality and community, Senja Coffee brings you the finest selection 
                   of coffee beans from around the world. Our expert baristas craft each cup with precision, 
                   ensuring you experience the perfect balance of flavor and aroma in every sip.</p>
                <p>From our signature espresso to refreshing cold brews, every drink is made with the same 
                   commitment to excellence that defines the Senja Coffee experience.</p>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=500&h=300&fit=crop" 
                     alt="Senja Coffee Shop" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Menu Section -->
<section id="menu" class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4">Our Coffee Menu</h2>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <!-- SAME COFFEE IMAGE FOR ALL ITEMS -->
        <?php $coffeeImage = 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=400&h=300&fit=crop'; ?>

        <!-- Hot Coffee Category -->
        <h4 class="mb-3 text-primary">☕ Hot Coffee</h4>
        <div class="row">
            <?php
            $stmt = $pdo->query("SELECT * FROM menu WHERE category = 'Coffee' ORDER BY name");
            $coffeeItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach($coffeeItems as $item):
            ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 menu-card shadow-sm">
                    <img src="<?php echo $coffeeImage; ?>" class="card-img-top" alt="<?php echo $item['name']; ?>" style="height: 250px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-primary"><?php echo $item['name']; ?></h5>
                        <p class="card-text flex-grow-1 text-muted"><?php echo $item['description']; ?></p>
                        <div class="mt-auto">
                            <p class="card-text h5 text-success"><strong>$<?php echo $item['price']; ?></strong></p>
                            <?php if (isLoggedIn() && !isAdmin()): ?>
                                <form method="POST" action="add_to_cart.php">
                                    <input type="hidden" name="menu_id" value="<?php echo $item['id']; ?>">
                                    <div class="input-group">
                                        <input type="number" name="quantity" value="1" min="1" max="10" class="form-control">
                                        <button type="submit" class="btn btn-primary">Add to Cart</button>
                                    </div>
                                </form>
                            <?php elseif (!isLoggedIn()): ?>
                                <a href="login.php" class="btn btn-outline-primary w-100">Login to Order</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Cold Coffee Category -->
        <h4 class="mb-3 mt-5 text-info">🧊 Cold Coffee</h4>
        <div class="row">
            <?php
            $stmt = $pdo->query("SELECT * FROM menu WHERE category = 'Cold Coffee' ORDER BY name");
            $coldItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (empty($coldItems)): ?>
                <div class="col-12">
                    <div class="alert alert-danger text-center">
                        <h5>❌ No Cold Coffee Items Found in Database</h5>
                        <p>Please run the SQL fix to add Cold Brew, Iced Americano, and Iced Latte to the database.</p>
                    </div>
                </div>
            <?php else: 
                foreach($coldItems as $item):
            ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 menu-card shadow-sm">
                    <img src="<?php echo $coffeeImage; ?>" class="card-img-top" alt="<?php echo $item['name']; ?>" style="height: 250px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-info"><?php echo $item['name']; ?></h5>
                        <p class="card-text flex-grow-1 text-muted"><?php echo $item['description']; ?></p>
                        <div class="mt-auto">
                            <p class="card-text h5 text-success"><strong>$<?php echo $item['price']; ?></strong></p>
                            <?php if (isLoggedIn() && !isAdmin()): ?>
                                <form method="POST" action="add_to_cart.php">
                                    <input type="hidden" name="menu_id" value="<?php echo $item['id']; ?>">
                                    <div class="input-group">
                                        <input type="number" name="quantity" value="1" min="1" max="10" class="form-control">
                                        <button type="submit" class="btn btn-primary">Add to Cart</button>
                                    </div>
                                </form>
                            <?php elseif (!isLoggedIn()): ?>
                                <a href="login.php" class="btn btn-outline-primary w-100">Login to Order</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>

        <!-- Tea Category -->
        <h4 class="mb-3 mt-5 text-success">🍵 Tea</h4>
        <div class="row">
            <?php
            $stmt = $pdo->query("SELECT * FROM menu WHERE category = 'Tea' ORDER BY name");
            $teaItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (empty($teaItems)): ?>
                <div class="col-12">
                    <div class="alert alert-danger text-center">
                        <h5>❌ No Tea Items Found in Database</h5>
                        <p>Please run the SQL fix to add Chai Latte, Earl Grey, and Green Tea to the database.</p>
                    </div>
                </div>
            <?php else: 
                foreach($teaItems as $item):
            ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 menu-card shadow-sm">
                    <img src="<?php echo $coffeeImage; ?>" class="card-img-top" alt="<?php echo $item['name']; ?>" style="height: 250px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-success"><?php echo $item['name']; ?></h5>
                        <p class="card-text flex-grow-1 text-muted"><?php echo $item['description']; ?></p>
                        <div class="mt-auto">
                            <p class="card-text h5 text-success"><strong>$<?php echo $item['price']; ?></strong></p>
                            <?php if (isLoggedIn() && !isAdmin()): ?>
                                <form method="POST" action="add_to_cart.php">
                                    <input type="hidden" name="menu_id" value="<?php echo $item['id']; ?>">
                                    <div class="input-group">
                                        <input type="number" name="quantity" value="1" min="1" max="10" class="form-control">
                                        <button type="submit" class="btn btn-primary">Add to Cart</button>
                                    </div>
                                </form>
                            <?php elseif (!isLoggedIn()): ?>
                                <a href="login.php" class="btn btn-outline-primary w-100">Login to Order</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>