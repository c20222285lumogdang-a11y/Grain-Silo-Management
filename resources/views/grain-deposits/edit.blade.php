<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Grain Deposit</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4ec;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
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
            margin-top: 5px;
            box-sizing: border-box;
        }

        button, a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #315b35;
            color: white;
            border: none;
            text-decoration: none;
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

    <h1>Edit Grain Deposit</h1>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('grain-deposits.update', $grainDeposit->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Farmer</label>
        <select name="farmer_id" required>
            @foreach ($farmers as $farmer)
                <option value="{{ $farmer->id }}"
                    {{ old('farmer_id', $grainDeposit->farmer_id) == $farmer->id ? 'selected' : '' }}>
                    {{ $farmer->farmer_name }}
                </option>
            @endforeach
        </select>

        <label>Grain Type</label>
        <select name="grain_type_id" required>
            @foreach ($grainTypes as $grainType)
                <option value="{{ $grainType->id }}"
                    {{ old('grain_type_id', $grainDeposit->grain_type_id) == $grainType->id ? 'selected' : '' }}>
                    {{ $grainType->grain_type }}
                </option>
            @endforeach
        </select>

        <label>Silo Bin</label>
        <select name="silo_bin_id" required>
            @foreach ($siloBins as $siloBin)
                <option value="{{ $siloBin->id }}"
                    {{ old('silo_bin_id', $grainDeposit->silo_bin_id) == $siloBin->id ? 'selected' : '' }}>
                    {{ $siloBin->silo_bin_number }}
                </option>
            @endforeach
        </select>

        <label>Moisture Percentage (%)</label>
        <input
            type="number"
            name="moisture_percentage"
            step="0.01"
            min="0"
            max="14.5"
            value="{{ old('moisture_percentage', $grainDeposit->moisture_percentage) }}"
            required
        >

        <label>Gross Weight (kg)</label>
        <input
            type="number"
            name="gross_weight_kg"
            step="0.01"
            min="0.01"
            value="{{ old('gross_weight_kg', $grainDeposit->gross_weight_kg) }}"
            required
        >

        <label>Tare Weight (kg)</label>
        <input
            type="number"
            name="tare_weight_kg"
            step="0.01"
            min="0"
            value="{{ old('tare_weight_kg', $grainDeposit->tare_weight_kg) }}"
            required
        >

        <button type="submit">Update Grain Deposit</button>

        <a href="{{ route('grain-deposits.index') }}">Cancel</a>

    </form>

</div>

</body>
</html>
