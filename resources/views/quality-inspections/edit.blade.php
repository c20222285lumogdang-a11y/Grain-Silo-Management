```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Quality Inspection</title>

    <style>
        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f0f4ec;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px #0001;
        }

        h1 { color: #315b35; }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button, .back {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            background: #315b35;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .error {
            color: red;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Quality Inspection</h1>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('quality-inspections.update', $qualityInspection->id) }}">
        @csrf
        @method('PUT')

        <label>Grain Deposit</label>
        <select name="grain_deposit_id" required>
            <option value="">Select Grain Deposit</option>

            @foreach ($deposits as $deposit)
                <option value="{{ $deposit->id }}"
                    {{ old('grain_deposit_id', $qualityInspection->grain_deposit_id) == $deposit->id ? 'selected' : '' }}>
                    Deposit #{{ $deposit->id }}
                    - {{ $deposit->farmer->farmer_name ?? 'Unknown Farmer' }}
                </option>
            @endforeach
        </select>

        <label>Moisture Percentage</label>
        <input
            type="number"
            name="moisture_percentage"
            step="0.01"
            min="0"
            max="100"
            value="{{ old('moisture_percentage', $qualityInspection->moisture_percentage) }}"
            required
        >

        <label>Inspection Date</label>
        <input
            type="date"
            name="inspection_date"
            value="{{ old('inspection_date', $qualityInspection->inspection_date) }}"
            required
        >

        <label>Status</label>
        <select name="status" required>
            <option value="accepted"
                {{ old('status', $qualityInspection->status) == 'accepted' ? 'selected' : '' }}>
                Accepted
            </option>

            <option value="rejected"
                {{ old('status', $qualityInspection->status) == 'rejected' ? 'selected' : '' }}>
                Rejected
            </option>
        </select>

        <label>Remarks</label>
        <textarea name="remarks" rows="4">{{ old('remarks', $qualityInspection->remarks) }}</textarea>

        <button type="submit">Update Inspection</button>

        <a href="{{ route('quality-inspections.index') }}" class="back">
            Cancel
        </a>

    </form>

</div>

</body>
</html>
```