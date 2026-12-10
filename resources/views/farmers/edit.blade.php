<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Farmer - Grain Silo Management</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4ec;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 550px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px #0001;
        }

        h1 {
            color: #315b35;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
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
            margin-top: 20px;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Farmer</h1>

    <form action="{{ route('farmers.update', $farmer->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Farmer Name</label>

        <input
            type="text"
            name="farmer_name"
            value="{{ old('farmer_name', $farmer->farmer_name) }}"
            required
        >

        @error('farmer_name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Cooperative ID</label>

        <input
            type="text"
            name="farmer_coop_id"
            value="{{ old('farmer_coop_id', $farmer->farmer_coop_id) }}"
            required
        >

        @error('farmer_coop_id')
            <p class="error">{{ $message }}</p>
        @enderror

        <br>

        <button type="submit">Update Farmer</button>

        <a href="{{ route('farmers.index') }}">Cancel</a>

    </form>

</div>

</body>
</html>
