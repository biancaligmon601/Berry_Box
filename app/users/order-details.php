
<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('customer');

$user_id = $_SESSION['user_id'];
$order_id = (int) ($_GET['id'] ?? 0);

// Verify that the order belongs to this customer
$stmt = $pdo->prepare("
    SELECT orders.*, payments.payment_method,
           payments.payment_status
    FROM orders
    LEFT JOIN payments
        ON orders.order_id = payments.order_id
    WHERE orders.order_id = ? AND orders.user_id = ?
");

$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: orders.php");
    exit;
}

// Get ordered cakes
$stmt = $pdo->prepare("
    SELECT order_items.*, cakes.cake_name
    FROM order_items
    INNER JOIN cakes
        ON order_items.cake_id = cakes.cake_id
    WHERE order_items.order_id = ?
");

$stmt->execute([$order_id]);
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Order Details - Berry Box</title>

<style>
body {
    font-family: Arial, sans-serif;
    color: #222;
    margin: 0;
}

.container {
    max-width: 750px;
    margin: 40px auto;
    padding: 20px;
}

.item {
    border-bottom: 1px solid #ddd;
    padding: 15px 0;
}

a {
    color: #222;
}
</style>
</head>

<body>

<div class="container">

<h2>Order Details #<?php echo $order['order_id']; ?></h2>

<p>
    <strong>Order Status:</strong>
    <?php echo htmlspecialchars($order['order_status']); ?>
</p>

<p>
    <strong>Payment Method:</strong>
    <?php echo htmlspecialchars($order['payment_method'] ?? 'Not specified'); ?>
</p>

<p>
    <strong>Payment Status:</strong>
    <?php echo htmlspecialchars($order['payment_status'] ?? 'Pending'); ?>
</p>

<p>
    <strong>Pickup Date:</strong>
    <?php echo htmlspecialchars($order['pickup_date'] ?? 'Not specified'); ?>
</p>

<h3>Ordered Cakes</h3>

<?php foreach ($items as $item): ?>

    <div class="item">

        <strong>
            <?php echo htmlspecialchars($item['cake_name']); ?>
        </strong>

        <p>
            Quantity: <?php echo $item['quantity']; ?>
        </p>

        <p>
            Price: ₱<?php echo number_format($item['price'], 2); ?>
        </p>

        <p>
            Subtotal: ₱<?php echo number_format($item['subtotal'], 2); ?>
        </p>

    </div>

<?php endforeach; ?>

<h2>
    Total: ₱<?php echo number_format($order['total_amount'], 2); ?>
</h2>

<a href="orders.php">Back to My Orders</a>

</div>

</body>
</html>
