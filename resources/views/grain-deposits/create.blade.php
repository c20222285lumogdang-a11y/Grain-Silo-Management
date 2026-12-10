<!DOCTYPE html>
<html>
<head>
    <title>Add Grain Deposit</title>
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
    <h1>Add Grain Deposit</h1>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('grain-deposits.store') }}" method="POST">
        @csrf

        <!-- FARMER -->
        <label>Farmer</label>
        <select name="farmer_id" required>
            <option value="">Select Farmer</option>
            @foreach ($farmers as $farmer)
                <option value="{{ $farmer->id }}"
                    {{ old('farmer_id') == $farmer->id ? 'selected' : '' }}>
                    {{ $farmer->farmer_name }}
                </option>
            @endforeach
        </select>

        <!-- GRAIN TYPE -->
        <label>Grain Type</label>
        <select name="grain_type_id" required>
            <option value="">Select Grain Type</option>
            @foreach ($grainTypes as $grainType)
                <option value="{{ $grainType->id }}"
                    {{ old('grain_type_id') == $grainType->id ? 'selected' : '' }}>
                    {{ $grainType->grain_type }}
                </option>
            @endforeach
        </select>

        <!-- SILO BIN -->
        <label>Silo Bin</label>
        <select name="silo_bin_id" required>
            <option value="">Select Silo Bin</option>
            @foreach ($siloBins as $siloBin)
                <option value="{{ $siloBin->id }}"
                    {{ old('silo_bin_id') == $siloBin->id ? 'selected' : '' }}>
                    {{ $siloBin->silo_bin_number }}
                </option>
            @endforeach
        </select>

        <!-- MOISTURE -->
        <label>Moisture Percentage</label>
        <input type="number"
               name="moisture_percentage"
               step="0.01"
               min="0"
               max="100"
               value="{{ old('moisture_percentage') }}"
               required>

        <!-- GROSS WEIGHT -->
        <label>Gross Weight (kg)</label>
        <input type="number"
               name="gross_weight_kg"
               step="0.01"
               min="0"
               value="{{ old('gross_weight_kg') }}"
               required>

        <!-- TARE WEIGHT -->
        <label>Tare Weight (kg)</label>
        <input type="number"
               name="tare_weight_kg"
               step="0.01"
               min="0"
               value="{{ old('tare_weight_kg') }}"
               required>

        <!-- STORAGE FEE -->
        <label>Storage Fee Per Ton</label>
        <input type="number"
               name="storage_fee_per_ton"
               step="0.01"
               min="0"
               value="{{ old('storage_fee_per_ton') }}"
               required>

        <button type="submit">Save Grain Deposit</button>

        <a href="{{ route('grain-deposits.index') }}">Cancel</a>

    </form>
</div>

</body>
</html>
