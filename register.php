
<?php
require_once 'config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email address.";

    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";

    } elseif ($password !== $confirm) {
        $message = "Passwords do not match.";

    } else {

        $check = $pdo->prepare(
            "SELECT user_id FROM users WHERE email = ?"
        );
        $check->execute([$email]);

        if ($check->fetch()) {
            $message = "Email already registered.";

        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $pdo->prepare(
                "INSERT INTO users (email, password, role)
                 VALUES (?, ?, 'customer')"
            );

            $stmt->execute([$email, $hashedPassword]);

            header("Location: login.php?registered=1");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | Berry Box</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: white;
        }

        .container {
            width: 90%;
            max-width: 380px;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        h2 {
            text-align: center;
        }

        p {
            text-align: center;
            color: #666;
        }

        label {
            display: block;
            margin: 15px 0 6px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #222;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .message {
            color: #b00020;
            font-size: 14px;
        }

        .footer {
            font-size: 14px;
            margin-top: 20px;
        }

        a {
            color: #222;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Berry Box</h2>
    <p>Create your account</p>

    <?php if ($message): ?>
        <div class="message">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password"
               minlength="8" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password"
               minlength="8" required>

        <button type="submit">Sign Up</button>

    </form>

    <p class="footer">
        Already have an account?
        <a href="login.php">Login</a>
    </p>

</div>

</body>
</html>
