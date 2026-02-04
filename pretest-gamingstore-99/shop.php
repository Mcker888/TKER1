<?php
require_once 'auth.php';
requireLogin();

$user = getCurrentUser();
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

$category_id = isset($_GET['category']) ? (int) $_GET['category'] : null;
$query = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id";
$params = [];

if ($category_id) {
    $query .= " WHERE p.category_id = ?";
    $params[] = $category_id;
}
$query .= " ORDER BY p.name ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Simplified Cart logic using session
if (isset($_POST['add_to_cart'])) {
    $product_id = (int) $_POST['product_id'];
    if (!isset($_SESSION['cart']))
        $_SESSION['cart'] = [];

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
    header("Location: shop.php?added=1");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - Gaming Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="sidebar">
        <div class="logo">Gaming Store</div>
        <ul class="nav-links">
            <li><a href="shop.php" class="active">Shop</a></li>
            <li><a href="cart.php">Cart (
                    <?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>)
                </a></li>
            <?php if (isAdmin()): ?>
                <li><a href="index.php">Admin Panel</a></li>
            <?php endif; ?>
            <li><a href="logout.php">Logout</a></li>
        </ul>
        <div style="margin-top: auto; padding-top: 2rem; color: var(--text-secondary); font-size: 0.8rem;">
            Logged in as: <strong style="color: var(--accent)">
                <?= htmlspecialchars($user['username']) ?>
            </strong>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Our Products</h1>
            <div class="filters">
                <a href="shop.php" class="btn <?= !$category_id ? 'btn-primary' : '' ?>"
                    style="text-decoration:none; margin-right:0.5rem;">All</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="?category=<?= $cat['id'] ?>" class="btn <?= $category_id == $cat['id'] ? 'btn-primary' : '' ?>"
                        style="text-decoration:none; margin-right:0.5rem; background-color: <?= $category_id == $cat['id'] ? 'var(--accent)' : 'var(--bg-card)' ?>; color: <?= $category_id == $cat['id'] ? 'var(--bg-dark)' : 'var(--text-primary)' ?>; border: 1px solid var(--border);">
                        <?= htmlspecialchars($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="stats-grid">
            <?php foreach ($products as $product): ?>
                <div class="card">
                    <div
                        style="height: 150px; background: var(--bg-dark); border-radius: 0.5rem; margin-bottom: 1rem; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1px solid var(--border);">
                        <?php if ($product['image_url']): ?>
                            <img src="<?= htmlspecialchars($product['image_url']) ?>"
                                style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <span style="color: var(--text-secondary)">No Image</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-title">
                        <?= htmlspecialchars($product['category_name']) ?>
                    </div>
                    <h3 style="margin-bottom: 0.5rem;">
                        <?= htmlspecialchars($product['name']) ?>
                    </h3>
                    <div class="card-value" style="font-size: 1.25rem; color: var(--accent); margin-bottom: 1rem;">฿
                        <?= number_format($product['price'], 2) ?>
                    </div>

                    <?php if ($product['stock_quantity'] > 0): ?>
                        <form method="POST">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <button type="submit" name="add_to_cart" class="btn btn-primary" style="width: 100%;">Add to
                                Cart</button>
                        </form>
                        <p style="font-size: 0.8rem; text-align: center; margin-top: 0.5rem; color: var(--text-secondary)">
                            <?= $product['stock_quantity'] ?> in stock
                        </p>
                    <?php else: ?>
                        <button class="btn"
                            style="width: 100%; background: var(--border); color: var(--text-secondary); cursor: not-allowed;"
                            disabled>Out of Stock</button>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>

</html>