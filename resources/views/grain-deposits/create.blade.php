<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Grain Deposit</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f3;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 7px;
            box-sizing: border-box;
        }

        button {
            margin-top: 25px;
            padding: 12px 20px;
            background: #198754;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        a {
            margin-left: 10px;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Add Grain Deposit</h2>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('grain-deposits.store') }}" method="POST">
        @csrf

        <label>Farmer</label>
        <select name="farmer_id" required>
            <option value="">-- Select Farmer --</option>
            @foreach ($farmers as $farmer)
                <option value="{{ $farmer->id }}"
                    {{ old('farmer_id') == $farmer->id ? 'selected' : '' }}>
                    {{ $farmer->farmer_name }}
                </option>
            @endforeach
        </select>

        <label>Grain Type</label>
        <select name="grain_type_id" required>
            <option value="">-- Select Grain Type --</option>
            @foreach ($grainTypes as $grainType)
                <option value="{{ $grainType->id }}"
                    {{ old('grain_type_id') == $grainType->id ? 'selected' : '' }}>
                    {{ $grainType->grain_type }}
                </option>
            @endforeach
        </select>

        <label>Silo Bin</label>
        <select name="silo_bin_id" required>
            <option value="">-- Select Silo Bin --</option>
            @foreach ($siloBins as $siloBin)
                <option value="{{ $siloBin->id }}"
                    {{ old('silo_bin_id') == $siloBin->id ? 'selected' : '' }}>
                    {{ $siloBin->silo_bin_number }}
                </option>
            @endforeach
        </select>

        <label>Gross Weight (kg)</label>
        <input type="number"
            name="gross_weight_kg"
            step="0.01"
            min="0.01"
            value="{{ old('gross_weight_kg') }}"
            required>

        <label>Tare Weight (kg)</label>
        <input type="number"
            name="tare_weight_kg"
            step="0.01"
            min="0"
            value="{{ old('tare_weight_kg') }}"
            required>

        <label>Moisture Percentage (%)</label>
        <input type="number"
            name="moisture_percentage"
            step="0.01"
            min="0"
            max="14.5"
            value="{{ old('moisture_percentage') }}"
            required>

        <button type="submit">Save Grain Deposit</button>

        <a href="{{ route('grain-deposits.index') }}">Cancel</a>
    </form>

</div>

</body>
</html>
