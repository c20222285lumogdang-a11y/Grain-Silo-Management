<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Details - Grain Silo Management</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4ec;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 600px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px #0001;
        }

        h1 {
            color: #315b35;
        }

        .details {
            padding: 15px;
            margin: 15px 0;
            background: #f0f4ec;
            border-radius: 5px;
        }

        a {
            display: inline-block;
            background: #315b35;
            color: white;
            padding: 10px 18px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Farmer Details</h1>

    <div class="details">
        <p><strong>Farmer ID:</strong> {{ $farmer->id }}</p>

        <p><strong>Farmer Name:</strong>
            {{ $farmer->farmer_name }}
        </p>

        <p><strong>Cooperative ID:</strong>
            {{ $farmer->farmer_coop_id }}
        </p>
    </div>

    <a href="{{ route('farmers.edit', $farmer->id) }}">
        Edit Farmer
    </a>

    <a href="{{ route('farmers.index') }}">
        Back to Farmers
    </a>

</div>

</body>
</html>
