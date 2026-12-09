
<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('customer');

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Berry Box - Customer Dashboard</title>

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
            padding: 20px 40px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        main {
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
        }

        .welcome {
            padding: 25px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        a {
            color: #222;
        }
    </style>
</head>

<body>

<header>
    <h2>Berry Box</h2>
    <a href="../../logout.php">Logout</a>
</header>

<main>
    <div class="welcome">
        <h2>Welcome, <?php echo htmlspecialchars($user['full_name']); ?>!</h2>
        <p>Welcome to your Berry Box Customer Dashboard.</p>
        <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
        <p>Phone: <?php echo htmlspecialchars($user['phone']); ?></p>
        <p>Address: <?php echo htmlspecialchars($user['address']); ?></p>
    </div>
</main>

</body>
</html>
