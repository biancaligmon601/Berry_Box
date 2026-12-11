
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berry Box</title>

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
            text-align: center;
            padding: 35px;
        }

        h1 {
            color: #222;
            font-size: 32px;
        }

        p {
            color: #666;
            margin-bottom: 30px;
        }

        a {
            display: block;
            padding: 13px;
            margin: 12px 0;
            border: 1px solid #222;
            border-radius: 5px;
            text-decoration: none;
            color: #222;
        }

        .signup {
            background: #222;
            color: white;
        }

        a:hover {
            opacity: 0.8;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Berry Box</h1>

        <p>Cake Ordering System</p>

        <a href="register.php" class="signup">
            Sign Up
        </a>

        <a href="login.php">
            Login
        </a>

    </div>

</body>
</html>
