
<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$error = "";

$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if ($full_name === "" || $phone === "" || $address === "") {
        $error = "Please complete all fields.";
    } else {
        $stmt = $pdo->prepare("
            UPDATE users
            SET full_name = ?, phone = ?, address = ?
            WHERE user_id = ?
        ");

        $stmt->execute([
            $full_name,
            $phone,
            $address,
            $user_id
        ]);

        if ($_SESSION['user_role'] === 'customer') {
            header("Location: app/users/index.php");
        } else {
            redirectByRole();
        }
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berry Box - Complete Profile</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: white;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 90%;
            max-width: 400px;
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #222;
        }

        p {
            text-align: center;
            color: #666;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #222;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>
    <div class="container">

        <h2>Complete Your Profile</h2>
        <p>Please provide your information.</p>

        <?php if ($error): ?>
            <p class="error">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <input
                type="text"
                name="full_name"
                placeholder="Full Name"
                value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>"
                required
            >

            <input
                type="tel"
                name="phone"
                placeholder="Phone Number"
                value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                required
            >

            <textarea
                name="address"
                placeholder="Complete Address"
                required
            ><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>

            <button type="submit">Save Information</button>

        </form>

    </div>
</body>
</html>
