<?php
require_once 'db.php';

// Fetch stats
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$low_stock = $pdo->query("SELECT COUNT(*) FROM products WHERE stock_quantity < 5")->fetchColumn();
$total_sales = $pdo->query("SELECT SUM(total_amount) FROM sales")->fetchColumn() ?: 0;

$recent_sales = $pdo->query("SELECT s.id, s.sale_date, s.total_amount 
                             FROM sales s 
                             ORDER BY s.sale_date DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gaming Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">Gaming Store</div>
        <ul class="nav-links">
            <li><a href="index.php" class="active">Dashboard</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="sales.php">Sales</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Dashboard</h1>
            <div class="user-info">Admin Account</div>
        </div>

        <div class="stats-grid">
            <div class="card">
                <div class="card-title">Total Products</div>
                <div class="card-value"><?= $total_products ?></div>
            </div>
            <div class="card">
                <div class="card-title">Low Stock Items</div>
                <div class="card-value" style="color: var(--danger)"><?= $low_stock ?></div>
            </div>
            <div class="card">
                <div class="card-title">Total Revenue</div>
                <div class="card-value" style="color: var(--success)">฿<?= number_format($total_sales, 2) ?></div>
            </div>
        </div>

        <div class="table-container">
            <div style="padding: 1.5rem; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                <h2 style="font-size: 1.25rem;">Recent Sales</h2>
                <a href="sales.php" style="color: var(--accent); text-decoration: none;">View All</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Sale ID</th>
                        <th>Date</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recent_sales)): ?>
                        <tr><td colspan="3" style="text-align: center;">No recent sales</td></tr>
                    <?php else: ?>
                        <?php foreach ($recent_sales as $sale): ?>
                            <tr>
                                <td>#<?= $sale['id'] ?></td>
                                <td><?= date('d M Y, H:i', strtotime($sale['sale_date'])) ?></td>
                                <td>฿<?= number_format($sale['total_amount'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
