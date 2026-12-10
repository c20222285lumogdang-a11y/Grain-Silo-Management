<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Grain Silo Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4ec;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 35px;
            width: 350px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #0002;
        }

        h2 {
            text-align: center;
            color: #315b35;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0 15px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #315b35;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        a {
            color: #315b35;
        }

        .error {
            color: red;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Create Account</h2>
    <p style="text-align:center;">Grain Silo Management System</p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <label>Full Name</label>
        <input type="text" name="name"
               value="{{ old('name') }}"
               placeholder="Enter your name" required>

        <label>Email Address</label>
        <input type="email" name="email"
               value="{{ old('email') }}"
               placeholder="Enter your email" required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Create password" required>

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation"
               placeholder="Confirm password" required>

        <button type="submit">Sign Up</button>
    </form>

    <p style="text-align:center;">
        Already have an account?
        <a href="{{ route('login') }}">Log In</a>
    </p>

</div>

</body>
</html>
