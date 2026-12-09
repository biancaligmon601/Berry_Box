
<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('admin');

// Get all customer orders
$stmt = $pdo->query("
    SELECT orders.*, users.email
    FROM orders
    JOIN users ON orders.user_id = users.user_id
    ORDER BY orders.order_date DESC
");

$orders = $stmt->fetchAll();

// Get all payment records
$stmt = $pdo->query("
    SELECT payments.*, users.email
    FROM payments
    JOIN orders ON payments.order_id = orders.order_id
    JOIN users ON orders.user_id = users.user_id
    ORDER BY payments.payment_id DESC
");

$payments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berry Box - Admin Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: white;
            color: #222;
        }

        h1, h2 {
            color: #222;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #f2f2f2;
        }

        a {
            color: #222;
            margin-right: 15px;
        }

        .logout {
            display: inline-block;
            margin-top: 15px;
        }
    </style>
</head>

<body>

    <h1>Berry Box Admin Dashboard</h1>
    <p>Welcome, Admin!</p>

    <hr>

    <!-- CUSTOMER ORDERS -->

    <h2>Customer Orders</h2>

    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Order Date</th>
            <th>Total Amount</th>
            <th>Status</th>
        </tr>

        <?php foreach ($orders as $order): ?>
        <tr>
            <td>#<?= $order['order_id'] ?></td>
            <td><?= htmlspecialchars($order['email']) ?></td>
            <td><?= htmlspecialchars($order['order_date']) ?></td>
            <td>₱<?= number_format($order['total_amount'], 2) ?></td>
            <td><?= htmlspecialchars($order['order_status']) ?></td>
        </tr>
        <?php endforeach; ?>

        <?php if (empty($orders)): ?>
        <tr>
            <td colspan="5">No customer orders yet.</td>
        </tr>
        <?php endif; ?>
    </table>

    <hr>

    <!-- PAYMENT RECORDS -->

    <h2>Payment Records</h2>

    <table>
        <tr>
            <th>Payment ID</th>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Payment Method</th>
            <th>Amount</th>
            <th>Payment Status</th>
        </tr>

        <?php foreach ($payments as $payment): ?>
        <tr>
            <td><?= $payment['payment_id'] ?></td>
            <td>#<?= $payment['order_id'] ?></td>
            <td><?= htmlspecialchars($payment['email']) ?></td>
            <td><?= htmlspecialchars($payment['payment_method']) ?></td>
            <td>₱<?= number_format($payment['amount'], 2) ?></td>
            <td><?= htmlspecialchars($payment['payment_status']) ?></td>
        </tr>
        <?php endforeach; ?>

        <?php if (empty($payments)): ?>
        <tr>
            <td colspan="6">No payment records yet.</td>
        </tr>
        <?php endif; ?>
    </table>

    <hr>

    <a class="logout" href="../../logout.php">Log out</a>

</body>
</html>
