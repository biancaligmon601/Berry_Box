
<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('customer');

$stmt = $pdo->prepare("
    SELECT * FROM orders
    WHERE user_id = ?
    ORDER BY order_date DESC
");

$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders - Berry Box</title>
</head>
<body>

<h1>My Orders</h1>

<table border="1" cellpadding="10">

    <tr>
        <th>Order ID</th>
        <th>Order Date</th>
        <th>Total Amount</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php foreach ($orders as $order): ?>
    <tr>
        <td>#<?= $order['order_id'] ?></td>
        <td><?= $order['order_date'] ?></td>
        <td>₱<?= number_format($order['total_amount'], 2) ?></td>
        <td><?= htmlspecialchars($order['order_status']) ?></td>
        <td>
            <a href="order-details.php?id=<?= $order['order_id'] ?>">
                View Details
            </a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

<br>
<a href="index.php">Back to Menu</a>

</body>
</html>
