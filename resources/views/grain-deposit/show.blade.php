<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Grain Deposit Details</title>
    <style>
        body { font-family: Arial; background: #f0f4ec; padding: 30px; }
        .container { background: white; max-width: 650px; margin: auto; padding: 30px; border-radius: 10px; }
        h1 { color: #315b35; }
        .details { background: #f0f4ec; padding: 15px; border-radius: 8px; margin: 15px 0; }
        a { display: inline-block; padding: 12px 18px; margin-top: 15px; border-radius: 5px; background: #315b35; color: white; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">

    <h1>Grain Deposit Details</h1>

    <div class="details">
        <p><strong>Deposit ID:</strong> {{ $grainDeposit->id }}</p>

        <p><strong>Farmer:</strong>
            {{ $grainDeposit->farmer->farmer_name ?? 'N/A' }}
        </p>

        <p><strong>Grain Type:</strong>
            {{ $grainDeposit->grainType->grain_type_name ?? 'N/A' }}
        </p>

        <p><strong>Silo Bin:</strong>
            {{ $grainDeposit->siloBin->silo_bin_number ?? 'N/A' }}
        </p>

        <p><strong>Moisture:</strong>
            {{ $grainDeposit->moisture_percentage }}%
        </p>

        <p><strong>Gross Weight:</strong>
            {{ $grainDeposit->gross_weight_kg }} kg
        </p>

        <p><strong>Tare Weight:</strong>
            {{ $grainDeposit->tare_weight_kg }} kg
        </p>

        <p><strong>Net Weight:</strong>
            {{ $grainDeposit->net_weight_kg }} kg
        </p>

        <p><strong>Storage Fee Per Ton:</strong>
            {{ number_format($grainDeposit->storage_fee_per_ton, 2) }}
        </p>

        <p><strong>Total Storage Cost:</strong>
            {{ number_format($grainDeposit->total_storage_cost, 2) }}
        </p>
    </div>

    <a href="{{ route('grain-deposits.edit', $grainDeposit->id) }}">
        Edit Deposit
    </a>

    <a href="{{ route('grain-deposits.index') }}">
        Back to Deposits
    </a>

</div>

</body>
</html>
