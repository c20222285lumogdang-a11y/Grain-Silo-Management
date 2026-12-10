<!DOCTYPE html>
<html>
<head>
    <title>Add Farmer - Grain Silo Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4ec;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            box-sizing: border-box;
        }

        button, a {
            display: inline-block;
            background: #315b35;
            color: white;
            padding: 12px 18px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Add New Farmer</h1>

    <form action="{{ route('farmers.store') }}" method="POST">
        @csrf

        <label>Farmer Name</label>
        <input type="text" name="farmer_name"
               value="{{ old('farmer_name') }}"
               placeholder="Enter farmer name" required>

        @error('farmer_name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Cooperative ID</label>
        <input type="text" name="farmer_coop_id"
               value="{{ old('farmer_coop_id') }}"
               placeholder="Enter cooperative ID" required>

        @error('farmer_coop_id')
            <p class="error">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Save Farmer</button>

        <a href="{{ route('farmers.index') }}">Back</a>
    </form>

</div>

</body>
</html>
