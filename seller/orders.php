<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller') {
    header('Location: ../login.php');
    exit();
}

$seller_id = $_SESSION['user_id'];
$query = "SELECT DISTINCT o.*, u.username 
          FROM orders o 
          JOIN order_items oi ON o.id = oi.order_id 
          JOIN products p ON oi.product_id = p.id 
          JOIN users u ON o.customer_id = u.id
          WHERE p.seller_id = $seller_id 
          ORDER BY o.created_at DESC";
$result = mysqli_query($conn, $query);

// Check for query errors
if (!$result) {
    $error_message = mysqli_error($conn);
    $result = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Seller</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1>Seller Dashboard</h1>
            <ul class="nav-links">
                <li><a href="dashboard.php">My Products</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h2>Orders for My Products</h2>
        <div class="dashboard-section">
            <?php if (isset($error_message)): ?>
                <div class="error">Database Error: <?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <table class="data-table">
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
                        <?php while ($order = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['username']); ?></td>
                                <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td><?php echo ucfirst($order['status']); ?></td>
                                <td><?php echo date('Y-m-d', strtotime($order['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="text-align: center; padding: 3rem; color: #7f8c8d;">
                    <p style="font-size: 3rem; margin-bottom: 1rem;">📦</p>
                    <h3>No Orders Yet</h3>
                    <p>Orders containing your products will appear here.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
