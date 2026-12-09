
<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('customer');

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT full_name FROM users WHERE user_id = ?
");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$stmt = $pdo->query("
    SELECT cakes.*, categories.category_name
    FROM cakes
    INNER JOIN categories
    ON cakes.category_id = categories.category_id
    WHERE cakes.is_available = 1
    ORDER BY cakes.cake_id DESC
");

$cakes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Berry Box - Cake Menu</title>



<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    background: #fff;
    color: #222;
}

header {
    padding: 18px 5%;
    border-bottom: 1px solid #ddd;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

header a {
    color: #222;
    text-decoration: none;
    margin-left: 18px;
}

.container {
    max-width: 1100px;
    margin: 35px auto;
    padding: 20px;
}

.welcome {
    margin-bottom: 30px;
}

.products {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 22px;
}

.card {
    border: 1px solid #ddd;
    border-radius: 6px;
    overflow: hidden;
}

.card img {
    width: 100%;
    height: 190px;
    object-fit: cover;
}

.details {
    padding: 16px;
}

.details p {
    color: #666;
    font-size: 14px;
}

.price {
    font-weight: bold;
    font-size: 18px;
}

button {
    width: 100%;
    padding: 11px;
    background: #222;
    color: white;
    border: none;
    cursor: pointer;
    border-radius: 4px;
}

button:hover {
    background: #444;
}

@media(max-width: 600px) {
    header {
        padding: 15px;
    }
}
</style>
</head>

<body>

<header>
    <h2>Berry Box</h2>

    <nav>

        <a href="index.php">Home</a>
        <a href="cart.php">Cart</a>
        <a href="orders.php">My Orders</a>
        <a href="../../logout.php">Logout</a>
    </nav>
</header>

<div class="container">

    <div class="welcome">
        <h2>
            Welcome, <?php echo htmlspecialchars($user['full_name']); ?>!
        </h2>
        <p>Choose your favorite cake and order now.</p>
    </div>

    <h2>Our Cake Menu</h2>

    <div class="products">

        <?php foreach ($cakes as $cake): ?>

        <div class="card">

            <img
                src="<?php echo htmlspecialchars($cake['image']); ?>"
                alt="<?php echo htmlspecialchars($cake['cake_name']); ?>"
            >

            <div class="details">

                <small>
                    <?php echo htmlspecialchars($cake['category_name']); ?>
                </small>

                <h3>
                    <?php echo htmlspecialchars($cake['cake_name']); ?>
                </h3>

                <p>
                    <?php echo htmlspecialchars($cake['description']); ?>
                </p>

                <div class="price">
                    ₱<?php echo number_format($cake['price'], 2); ?>
                </div>

                <br>

                <form action="cart.php" method="POST">
                    <input type="hidden" name="cake_id"
                           value="<?php echo $cake['cake_id']; ?>">

                    <input type="hidden" name="quantity" value="1">

                    <button type="submit">Add to Cart</button>
                </form>

            </div>
        </div>

        <?php endforeach; ?>

    </div>

</div>

</body>
</html>
