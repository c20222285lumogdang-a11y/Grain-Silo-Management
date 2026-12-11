<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Grain Type</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f4ec; padding: 30px; }
        .container { max-width: 550px; margin: auto; background: white; padding: 25px; border-radius: 10px; }
        h1 { color: #315b35; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input { width: 100%; box-sizing: border-box; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 5px; }
        button { margin-top: 20px; background: #315b35; color: white; padding: 11px 18px; border: none; border-radius: 5px; cursor: pointer; }
        a { color: #315b35; margin-left: 10px; }
        .error { color: red; }
    </style>
</head>
<body>
<div class="container">

    <h1>Add Grain Type</h1>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('grain-types.store') }}" method="POST">
        @csrf

        <label for="grain_type">Grain Type</label>
        <input type="text" id="grain_type" name="grain_type"
               value="{{ old('grain_type') }}"
               placeholder="Example: Rice" required>

        <label for="storage_fee_per_ton">Storage Fee per Ton</label>
        <input type="number" id="storage_fee_per_ton" name="storage_fee_per_ton"
               value="{{ old('storage_fee_per_ton') }}"
               step="0.01" min="0" placeholder="Example: 150.00" required>

        <button type="submit">Save Grain Type</button>
        <a href="{{ route('grain-types.index') }}">Cancel</a>
    </form>

</div>
</body>
</html>
