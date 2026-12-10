<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Grain Deposit</title>
    <style>
        body { font-family: Arial; background: #f0f4ec; padding: 30px; }
        .container { background: white; max-width: 600px; margin: auto; padding: 30px; border-radius: 10px; }
        h1 { color: #315b35; }
        label { display: block; margin-top: 15px; }
        input, select { width: 100%; padding: 12px; margin-top: 7px; box-sizing: border-box; }
        button, a { display: inline-block; padding: 12px 18px; margin-top: 20px; border: none; border-radius: 5px; background: #315b35; color: white; text-decoration: none; cursor: pointer; }
        .error { color: red; }
    </style>
</head>
<body>

<div class="container">

    <h1>Edit Grain Deposit</h1>

    <form action="{{ route('grain-deposits.update', $grainDeposit->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <label>Farmer</label>
        <select name="farmer_id" required>
            @foreach($farmers as $farmer)
                <option value="{{ $farmer->id }}"
                    {{ old('farmer_id', $grainDeposit->farmer_id) == $farmer->id ? 'selected' : '' }}>
                    {{ $farmer->farmer_name }}
                </option>
            @endforeach
        </select>
        @error('farmer_id') <p class="error">{{ $message }}</p> @enderror

        <label>Grain Type</label>
        <select name="grain_type_id" required>
            @foreach($grainTypes as $grainType)
                <option value="{{ $grainType->id }}"
                    {{ old('grain_type_id', $grainDeposit->grain_type_id) == $grainType->id ? 'selected' : '' }}>
                    {{ $grainType->grain_type_name }}
                </option>
            @endforeach
        </select>
        @error('grain_type_id') <p class="error">{{ $message }}</p> @enderror

        <label>Silo Bin</label>
        <select name="silo_bin_id" required>
            @foreach($siloBins as $siloBin)
                <option value="{{ $siloBin->id }}"
                    {{ old('silo_bin_id', $grainDeposit->silo_bin_id) == $siloBin->id ? 'selected' : '' }}>
                    {{ $siloBin->silo_bin_number }}
                </option>
            @endforeach
        </select>
        @error('silo_bin_id') <p class="error">{{ $message }}</p> @enderror

        <label>Moisture Percentage</label>
        <input type="number" name="moisture_percentage" step="0.01"
               value="{{ old('moisture_percentage', $grainDeposit->moisture_percentage) }}"
               required>
        @error('moisture_percentage') <p class="error">{{ $message }}</p> @enderror

        <label>Gross Weight (kg)</label>
        <input type="number" name="gross_weight_kg" step="0.01"
               value="{{ old('gross_weight_kg', $grainDeposit->gross_weight_kg) }}"
               required>
        @error('gross_weight_kg') <p class="error">{{ $message }}</p> @enderror

        <label>Tare Weight (kg)</label>
        <input type="number" name="tare_weight_kg" step="0.01"
               value="{{ old('tare_weight_kg', $grainDeposit->tare_weight_kg) }}"
               required>
        @error('tare_weight_kg') <p class="error">{{ $message }}</p> @enderror

        <label>Storage Fee Per Ton</label>
        <input type="number" name="storage_fee_per_ton" step="0.01"
               value="{{ old('storage_fee_per_ton', $grainDeposit->storage_fee_per_ton) }}"
               required>
        @error('storage_fee_per_ton') <p class="error">{{ $message }}</p> @enderror

        <button type="submit">Update Grain Deposit</button>
        <a href="{{ route('grain-deposits.index') }}">Cancel</a>

    </form>

</div>

</body>
</html>
