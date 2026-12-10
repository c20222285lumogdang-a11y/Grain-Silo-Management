<!DOCTYPE html>
<html>
<head>
    <title>View Grain Deposit</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4ec;
            padding: 30px;
        }
        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }
        p {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #315b35;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Grain Deposit Details</h1>

    <p><strong>Deposit ID:</strong> {{ $grainDeposit->id }}</p>
    <p><strong>Farmer:</strong> {{ $grainDeposit->farmer->farmer_name ?? 'N/A' }}</p>
    <p><strong>Grain Type:</strong> {{ $grainDeposit->grainType->grain_type ?? 'N/A' }}</p>
    <p><strong>Silo Bin:</strong> {{ $grainDeposit->siloBin->silo_bin_number ?? 'N/A' }}</p>
    <p><strong>Moisture:</strong> {{ $grainDeposit->moisture_percentage }}%</p>
    <p><strong>Gross Weight:</strong> {{ $grainDeposit->gross_weight_kg }} kg</p>
    <p><strong>Tare Weight:</strong> {{ $grainDeposit->tare_weight_kg }} kg</p>
    <p><strong>Net Weight:</strong> {{ $grainDeposit->net_weight_kg }} kg</p>
    <p><strong>Storage Fee Per Ton:</strong> {{ $grainDeposit->storage_fee_per_ton }}</p>
    <p><strong>Total Storage Cost:</strong> {{ $grainDeposit->total_storage_cost }}</p>

    <a href="{{ route('grain-deposits.index') }}">Back to Grain Deposits</a>
    <a href="{{ route('grain-deposits.edit', $grainDeposit->id) }}">Edit Deposit</a>
</div>
</body>
</html>
