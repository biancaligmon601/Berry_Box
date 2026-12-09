
<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('customer');

$order_id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT * FROM orders
    WHERE order_id = ? AND user_id = ?
");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: index.php");
    exit;
}
?>

<h2>Order Placed Successfully!</h2>

<p>Your order number is: #<?php echo $order['order_id']; ?></p>

<p>Total: ₱<?php echo number_format($order['total_amount'], 2); ?></p>

<a href="orders.php">View My Orders</a>
<a href="index.php">Back to Menu</a>
