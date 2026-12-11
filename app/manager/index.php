
<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('manager');

$statuses = [
    'Pending',
    'Confirmed',
    'Preparing',
    'Ready',
    'Completed',
    'Cancelled'
];



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = (int) $_POST['order_id'];
    $status = $_POST['order_status'];

    if (in_array($status, $statuses, true)) {
        $stmt = $pdo->prepare(
            "UPDATE orders SET order_status = ? WHERE order_id = ?"
        );
        $stmt->execute([$status, $order_id]);
    }

    header("Location: index.php");
    exit;
}

$stmt = $pdo->query("
    SELECT orders.*, users.email
    FROM orders
    JOIN users ON orders.user_id = users.user_id
    ORDER BY orders.order_date DESC
");

$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Berry Box - Manager</title>
</head>
<body>

<h1>Berry Box Manager Dashboard</h1>
<h2>Manage Customer Orders</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Order ID</th>
        <th>Customer</th>
        <th>Total</th>
        <th>Status</th>
        <th>Update</th>
    </tr>

    <?php foreach ($orders as $order): ?>
    <tr>
        <td><?= $order['order_id'] ?></td>
        <td><?= htmlspecialchars($order['email']) ?></td>
        <td>₱<?= number_format($order['total_amount'], 2) ?></td>
        <td><?= htmlspecialchars($order['order_status']) ?></td>
        <td>
            <form method="POST">
                <input type="hidden" name="order_id"
                       value="<?= $order['order_id'] ?>">

                <select name="order_status">
                    <?php foreach ($statuses as $status): ?>
                        <option value="<?= $status ?>"
                            <?= $order['order_status'] === $status ? 'selected' : '' ?>>
                            <?= $status ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit">Update</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

<br>
<a href="../../logout.php">Logout</a>

</body>
</html>
