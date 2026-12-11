
<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('customer');

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ADD TO CART
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cake_id'])) {

    $cake_id = (int) $_POST['cake_id'];
    $quantity = max(1, (int) ($_POST['quantity'] ?? 1));

    $stmt = $pdo->prepare("
        SELECT cake_id FROM cakes
        WHERE cake_id = ? AND is_available = 1
    ");
    $stmt->execute([$cake_id]);

    if ($stmt->fetch()) {
        $_SESSION['cart'][$cake_id] =
            ($_SESSION['cart'][$cake_id] ?? 0) + $quantity;
    }

    header("Location: cart.php");
    exit;
}

// UPDATE QUANTITIES
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {

    foreach ($_POST['quantities'] ?? [] as $id => $qty) {

        $id = (int) $id;
        $qty = (int) $qty;

        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } elseif (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = min($qty, 99);
        }
    }

    header("Location: cart.php");
    exit;
}

// REMOVE ITEM
if (isset($_GET['remove'])) {

    $cake_id = (int) $_GET['remove'];
    unset($_SESSION['cart'][$cake_id]);

    header("Location: cart.php");
    exit;
}

// GET CART PRODUCTS
$cartItems = [];
$total = 0;

if (!empty($_SESSION['cart'])) {

    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare("
        SELECT * FROM cakes
        WHERE cake_id IN ($placeholders)
    ");
    $stmt->execute($ids);

    $cartItems = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Berry Box - Shopping Cart</title>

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
    margin-left: 15px;
}

.container {
    max-width: 900px;
    margin: 35px auto;
    padding: 20px;
}

.item {
    display: flex;
    gap: 20px;
    align-items: center;
    padding: 18px 0;
    border-bottom: 1px solid #ddd;
}

.item img {
    width: 110px;
    height: 100px;
    object-fit: cover;
}

.info {
    flex: 1;
}

input[type="number"] {
    width: 65px;
    padding: 8px;
}

button {
    background: #222;
    color: white;
    border: none;
    padding: 10px 16px;
    cursor: pointer;
    border-radius: 4px;
}

.remove {
    color: #b00020;
    text-decoration: none;
    font-size: 14px;
}

.total {
    text-align: right;
    margin-top: 25px;
}

@media(max-width: 600px) {
    .item {
        flex-wrap: wrap;
    }
}
</style>
</head>

<body>

<header>
    <h2>Berry Box</h2>

    <nav>
        <a href="index.php">Menu</a>
        <a href="cart.php">Cart</a>
        <a href="orders.php">My Orders</a>
        <a href="../../logout.php">Logout</a>
    </nav>
</header>

<div class="container">

<h2>My Shopping Cart</h2>

<?php if (empty($cartItems)): ?>

    <p>Your cart is empty.</p>
    <a href="index.php">Browse Cakes</a>

<?php else: ?>

<form method="POST">

    <?php foreach ($cartItems as $item): ?>

        <?php
        $id = $item['cake_id'];
        $quantity = $_SESSION['cart'][$id];
        $subtotal = $item['price'] * $quantity;
        $total += $subtotal;
        ?>

        <div class="item">

            <img
                src="<?php echo htmlspecialchars($item['image']); ?>"
                alt="Cake"
            >

            <div class="info">

                <h3>
                    <?php echo htmlspecialchars($item['cake_name']); ?>
                </h3>

                <p>
                    ₱<?php echo number_format($item['price'], 2); ?>
                </p>

                <label>Quantity:</label>
                

                <input
                    type="number"
                    name="quantities[<?php echo $id; ?>]"
                    value="<?php echo $quantity; ?>"
                    min="0"
                    max="99"
                >

                <p>
                    Subtotal: ₱<?php echo number_format($subtotal, 2); ?>
                </p>

                <a class="remove"
                   href="cart.php?remove=<?php echo $id; ?>"
                   onclick="return confirm('Remove this cake?');">
                   Remove
                </a>

            </div>

        </div>

    <?php endforeach; ?>

    <br>

    <button type="submit" name="update_cart">
        Update Cart
    </button>

</form>

<div class="total">

    <h2>
        Total: ₱<?php echo number_format($total, 2); ?>
    </h2>

    <a href="index.php">Continue Shopping</a>

    <br><br>

    <button type="button"
        onclick="window.location.href='checkout.php'">
        Proceed to Checkout
    </button>

</div>

<?php endif; ?>

</div>

</body>
</html>
