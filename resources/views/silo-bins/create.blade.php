<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Silo Bin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4ec;
            padding: 30px;
        }

        .container {
            max-width: 550px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #315b35;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            margin-top: 20px;
            background: #315b35;
            color: white;
            padding: 11px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        a {
            color: #315b35;
            margin-left: 10px;
        }

        .error {
            color: red;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add Silo Bin</h1>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('silo-bins.store') }}" method="POST">
            @csrf

            <label for="silo_bin_number">Silo Bin Number</label>
            <input
                type="text"
                id="silo_bin_number"
                name="silo_bin_number"
                value="{{ old('silo_bin_number') }}"
                placeholder="Example: BIN-01"
                required
            >

            <label for="location">Location</label>
            <textarea
                id="location"
                name="location"
                placeholder="Enter silo bin location"
            >{{ old('location') }}</textarea>

            <button type="submit">Save Silo Bin</button>
            <a href="{{ route('silo-bins.index') }}">Cancel</a>
        </form>
    </div>
</body>
</html>
