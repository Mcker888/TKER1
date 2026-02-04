<?php
require_once 'auth.php';
requireLogin();

$user = getCurrentUser();

if (!isset($_SESSION['cart']))
    $_SESSION['cart'] = [];

// Handle updates
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $id => $qty) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = (int) $qty;
        }
    }
    header("Location: cart.php");
    exit();
}

if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][(int) $_GET['remove']]);
    header("Location: cart.php");
    exit();
}

// Handle checkout
if (isset($_POST['checkout'])) {
    if (!empty($_SESSION['cart'])) {
        $pdo->beginTransaction();
        try {
            $total_amount = 0;
            // First calculate total and check stock
            foreach ($_SESSION['cart'] as $id => $qty) {
                $stmt = $pdo->prepare("SELECT price, stock_quantity FROM products WHERE id = ?");
                $stmt->execute([$id]);
                $p = $stmt->fetch();
                if ($p['stock_quantity'] < $qty)
                    throw new Exception("Insufficient stock for some items.");
                $total_amount += $p['price'] * $qty;
            }

            // Create Sale
            $stmt = $pdo->prepare("INSERT INTO sales (user_id, total_amount) VALUES (?, ?)");
            $stmt->execute([$user['id'], $total_amount]);
            $sale_id = $pdo->lastInsertId();

            // Create Sale Items and update stock
            foreach ($_SESSION['cart'] as $id => $qty) {
                $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
                $stmt->execute([$id]);
                $p = $stmt->fetch();

                $stmt = $pdo->prepare("INSERT INTO sale_items (sale_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
                $stmt->execute([$sale_id, $id, $qty, $p['price']]);

                $stmt = $pdo->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");
                $stmt->execute([$qty, $id]);
            }

            $pdo->commit();
            $_SESSION['cart'] = [];
            $success = "Purchase successful!";
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = $e->getMessage();
        }
    }
}

$cart_items = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    foreach ($stmt->fetchAll() as $product) {
        $qty = $_SESSION['cart'][$product['id']];
        $subtotal = $product['price'] * $qty;
        $total += $subtotal;
        $cart_items[] = array_merge($product, ['qty' => $qty, 'subtotal' => $subtotal]);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - Gaming Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="sidebar">
        <div class="logo">Gaming Store</div>
        <ul class="nav-links">
            <li><a href="shop.php">Shop</a></li>
            <li><a href="cart.php" class="active">Cart (
                    <?= array_sum($_SESSION['cart']) ?>)
                </a></li>
            <?php if (isAdmin()): ?>
                <li><a href="index.php">Admin Panel</a></li>
            <?php endif; ?>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Shopping Cart</h1>
        </div>

        <?php if (isset($success)): ?>
            <div
                style="background: rgba(34,197,94,0.1); color: var(--success); padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; border: 1px solid var(--success);">
                <?= $success ?>
            </div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div
                style="background: rgba(239,68,68,0.1); color: var(--danger); padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; border: 1px solid var(--danger);">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <?php if (empty($cart_items)): ?>
                <div style="padding: 3rem; text-align: center; color: var(--text-secondary);">
                    Your cart is empty. <a href="shop.php" style="color: var(--accent);">Browse Products</a>
                </div>
            <?php else: ?>
                <form method="POST">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                                <tr>
                                    <td>
                                        <?= htmlspecialchars($item['name']) ?>
                                    </td>
                                    <td>฿
                                        <?= number_format($item['price'], 2) ?>
                                    </td>
                                    <td>
                                        <input type="number" name="quantity[<?= $item['id'] ?>]" value="<?= $item['qty'] ?>"
                                            min="1" max="<?= $item['stock_quantity'] ?>" class="form-control"
                                            style="width: 80px; padding: 0.4rem;">
                                    </td>
                                    <td>฿
                                        <?= number_format($item['subtotal'], 2) ?>
                                    </td>
                                    <td><a href="?remove=<?= $item['id'] ?>"
                                            style="color: var(--danger); text-decoration: none;">&times; Remove</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" style="text-align: right; font-weight: 700;">Total:</td>
                                <td colspan="2" style="font-size: 1.5rem; font-weight: 700; color: var(--accent);">฿
                                    <?= number_format($total, 2) ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                    <div style="padding: 1.5rem; display: flex; justify-content: space-between;">
                        <button type="submit" name="update_cart" class="btn"
                            style="background: var(--bg-dark); color: var(--text-primary); border: 1px solid var(--border);">Update
                            Cart</button>
                        <button type="submit" name="checkout" class="btn btn-primary">Checkout & Pay</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>