<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grain Silo Management System</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f0f4ec;
            color: #315b35;
        }

        .container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 25px;
        }

        h1 {
            font-size: 35px;
        }

        p {
            color: #666;
            max-width: 550px;
            line-height: 1.6;
        }

        .buttons {
            margin-top: 25px;
        }

        a {
            display: inline-block;
            padding: 13px 25px;
            margin: 8px;
            border-radius: 6px;
            text-decoration: none;
            background: #315b35;
            color: white;
        }

        .register {
            background: white;
            color: #315b35;
            border: 1px solid #315b35;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>🌾 Grain Silo Management System</h1>

    <h2>Welcome to Our Agricultural Storage System</h2>

    <p>
        Manage agricultural grain deposits, monitor grain quality,
        and maintain accurate farmer storage records in one system.
    </p>

    <div class="buttons">
        <a href="{{ route('login') }}">Sign In</a>

        <a href="{{ route('register') }}" class="register">
            Create Account
        </a>
    </div>

</div>

</body>
</html>
