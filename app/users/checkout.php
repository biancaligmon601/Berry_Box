
<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('customer');

$user_id = $_SESSION['user_id'];

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

// Get customer information
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get cart products from database
$ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));

$stmt = $pdo->prepare("
    SELECT * FROM cakes
    WHERE cake_id IN ($placeholders)
    AND is_available = 1
");
$stmt->execute($ids);
$items = $stmt->fetchAll();

$total = 0;

foreach ($items as $item) {
    $total += $item['price'] * $_SESSION['cart'][$item['cake_id']];
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $pickup_date = $_POST['pickup_date'] ?? '';
    $delivery_address = trim($_POST['delivery_address'] ?? '');
    $instructions = trim($_POST['instructions'] ?? '');
    $payment_method = $_POST['payment_method'] ?? '';

    $allowed_methods = ['Cash', 'GCash', 'Bank Transfer'];
    

    if (
        !$pickup_date ||
        $pickup_date < date('Y-m-d') ||
        !in_array($payment_method, $allowed_methods, true)
    ) {
        $error = "Please check your pickup date and payment method.";
    } else {

        try {
            $pdo->beginTransaction();

            // Create order
            $stmt = $pdo->prepare("
                INSERT INTO orders
                (user_id, pickup_date, delivery_address,
                 total_amount, special_instructions)
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $user_id,
                $pickup_date,
                $delivery_address,
                $total,
                $instructions
            ]);

            $order_id = $pdo->lastInsertId();

            // Save order items
            $insertItem = $pdo->prepare("
                INSERT INTO order_items
                (order_id, cake_id, quantity, price, subtotal)
                VALUES (?, ?, ?, ?, ?)
            ");

            foreach ($items as $item) {

                $cake_id = $item['cake_id'];
                $quantity = $_SESSION['cart'][$cake_id];
                $price = $item['price'];
                $subtotal = $price * $quantity;

                $insertItem->execute([
                    $order_id,
                    $cake_id,
                    $quantity,
                    $price,
                    $subtotal
                ]);
            }

            // Save payment record
            $stmt = $pdo->prepare("
                INSERT INTO payments
                (order_id, payment_method, amount)
                VALUES (?, ?, ?)
            ");

            $stmt->execute([
                $order_id,
                $payment_method,
                $total
            ]);

            $pdo->commit();

            // Clear cart after successful order
            unset($_SESSION['cart']);

            header("Location: order-success.php?id=" . $order_id);
            exit;

        } catch (Exception $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = "Unable to place your order. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Berry Box - Checkout</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    background: white;
    color: #222;
}

header {
    padding: 18px 5%;
    border-bottom: 1px solid #ddd;
    display: flex;
    justify-content: space-between;
}

header a {
    color: #222;
    text-decoration: none;
}

.container {
    max-width: 700px;
    margin: 35px auto;
    padding: 20px;
}

form {
    border: 1px solid #ddd;
    padding: 22px;
    border-radius: 5px;
}

label {
    display: block;
    margin-top: 17px;
    margin-bottom: 7px;
}

input, textarea, select {
    width: 100%;
    padding: 11px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

textarea {
    resize: vertical;
}

button {
    margin-top: 22px;
    width: 100%;
    padding: 13px;
    background: #222;
    color: white;
    border: none;
    cursor: pointer;
    border-radius: 4px;
}

.error {
    color: #b00020;
}

.total {
    margin-top: 20px;
    font-size: 20px;
    font-weight: bold;
}
</style>
</head>

<body>

<header>
    <h2>Berry Box</h2>
    <a href="cart.php">Back to Cart</a>
</header>

<div class="container">

<h2>Checkout</h2>
<p>Please complete your order details.</p>

<?php if ($error): ?>
    <p class="error">
        <?php echo htmlspecialchars($error); ?>
    </p>
<?php endif; ?>

<form method="POST">

    <label>Customer Name</label>
    <input type="text"
        value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>"
        readonly>

    <label>Pickup Date</label>
    <input type="date"
        name="pickup_date"
        min="<?php echo date('Y-m-d'); ?>"
        required>

    <label>Delivery Address</label>
    <textarea name="delivery_address"
        rows="3"
        placeholder="Enter delivery address (if applicable)"><?php echo htmlspecialchars($_POST['delivery_address'] ?? ''); ?></textarea>

    <label>Special Instructions</label>
    <textarea name="instructions"
        rows="3"
        placeholder="Example: Write Happy Birthday on the cake."><?php echo htmlspecialchars($_POST['instructions'] ?? ''); ?></textarea>

    <label>Payment Method</label>
    <select name="payment_method" required>
        <option value="">Select Payment Method</option>
        <option value="Cash">Cash</option>
        <option value="GCash">GCash</option>
        <option value="Bank Transfer">Bank Transfer</option>
    </select>

    <div class="total">
        Total: ₱<?php echo number_format($total, 2); ?>
    </div>

    <button type="submit">Place Order</button>

</form>

</div>

</body>
</html>
