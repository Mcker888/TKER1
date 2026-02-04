<?php
require_once 'auth.php';
requireAdmin();

$user = getCurrentUser();

// Handle delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: products.php");
    exit();
}

// Handle add product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $stmt = $pdo->prepare("INSERT INTO products (name, category_id, price, stock_quantity) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['name'], $_POST['category_id'], $_POST['price'], $_POST['stock_quantity']]);
    header("Location: products.php");
    exit();
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
$products = $pdo->query("SELECT p.*, c.name as category_name 
                         FROM products p 
                         LEFT JOIN categories c ON p.category_id = c.id 
                         ORDER BY p.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Gaming Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="sidebar">
        <div class="logo">Gaming Store</div>
        <ul class="nav-links">
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="products.php" class="active">Products</a></li>
            <li><a href="shop.php">View Shop</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
        <div style="margin-top: auto; padding-top: 2rem; color: var(--text-secondary); font-size: 0.8rem;">
            Admin: <strong style="color: var(--accent)"><?= htmlspecialchars($user['username']) ?></strong>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Product Management</h1>
            <button class="btn btn-primary" onclick="document.getElementById('add-modal').style.display='flex'">+ Add
                Product</button>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>#<?= $product['id'] ?></td>
                            <td style="font-weight: 600;"><?= htmlspecialchars($product['name']) ?></td>
                            <td><?= htmlspecialchars($product['category_name'] ?: 'N/A') ?></td>
                            <td>฿<?= number_format($product['price'], 2) ?></td>
                            <td>
                                <span
                                    style="color: <?= $product['stock_quantity'] < 5 ? 'var(--danger)' : 'var(--success)' ?>">
                                    <?= $product['stock_quantity'] ?>
                                </span>
                            </td>
                            <td>
                                <a href="?delete=<?= $product['id'] ?>" class="btn btn-danger"
                                    style="text-decoration: none; font-size: 0.8rem;"
                                    onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div id="add-modal"
        style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.8); align-items:center; justify-content:center; padding: 2rem; z-index: 100;">
        <div class="card" style="width:100%; max-width:500px;">
            <div style="display:flex; justify-content:space-between; margin-bottom:1.5rem;">
                <h2>Add New Product</h2>
                <button onclick="document.getElementById('add-modal').style.display='none'"
                    style="background:none; border:none; color:var(--text-secondary); cursor:pointer;">&times;</button>
            </div>
            <form method="POST">
                <input type="hidden" name="add_product" value="1">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="category_id" class="form-control" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                    <div class="form-group">
                        <label>Price (฿)</label>
                        <input type="number" step="0.01" name="price" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Stock</label>
                        <input type="number" name="stock_quantity" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%; margin-top:1rem;">Save Product</button>
            </form>
        </div>
    </div>
</body>

</html>