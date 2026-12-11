```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quality Inspection Details</title>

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

        .detail {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        .label {
            font-weight: bold;
            color: #315b35;
        }

        .button {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 18px;
            border-radius: 5px;
            background: #315b35;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Quality Inspection Details</h1>

    <div class="detail">
        <span class="label">Inspection ID:</span>
        {{ $qualityInspection->id }}
    </div>

    <div class="detail">
        <span class="label">Grain Deposit ID:</span>
        {{ $qualityInspection->grain_deposit_id }}
    </div>

    <div class="detail">
        <span class="label">Farmer:</span>
        {{ $qualityInspection->grainDeposit->farmer->farmer_name ?? 'Unknown Farmer' }}
    </div>

    <div class="detail">
        <span class="label">Grain Type:</span>
        {{ $qualityInspection->grainDeposit->grainType->grain_type ?? 'Unknown' }}
    </div>

    <div class="detail">
        <span class="label">Moisture Percentage:</span>
        {{ $qualityInspection->moisture_percentage }}%
