<?php
require_once 'auth.php';
requireAdmin();

$user = getCurrentUser();

$sales = $pdo->query("SELECT s.*, u.username 
                      FROM sales s 
                      LEFT JOIN users u ON s.user_id = u.id 
                      ORDER BY s.sale_date DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales History - Gaming Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="sidebar">
        <div class="logo">Gaming Store</div>
        <ul class="nav-links">
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="sales.php" class="active">Sales</a></li>
            <li><a href="shop.php">View Shop</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Sales History</h1>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($sales)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">No sales recorded yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($sales as $sale): ?>
                            <tr>
                                <td>#
                                    <?= $sale['id'] ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($sale['username'] ?: 'Guest') ?>
                                </td>
                                <td>
                                    <?= date('d M Y, H:i', strtotime($sale['sale_date'])) ?>
                                </td>
                                <td style="font-weight: 600; color: var(--success);">฿
                                    <?= number_format($sale['total_amount'], 2) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>