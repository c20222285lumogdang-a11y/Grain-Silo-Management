<!DOCTYPE html>
<html>
<head>
    <title>Grain Deposits</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4ec;
            padding: 30px;
        }
        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #315b35;
            color: white;
        }
        a, button {
            background: #315b35;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .message { color: green; }
    </style>
</head>
<body>

<div class="container">
    <h1>Grain Deposit Management</h1>

    @if (session('success'))
        <p class="message">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    <a href="{{ route('grain-deposits.create') }}">+ Add Grain Deposit</a>
    <a href="{{ route('dashboard') }}">Back to Dashboard</a>

    <table>
        <thead>
            <tr>
                <th>Farmer</th>
                <th>Grain Type</th>
                <th>Silo Bin</th>
                <th>Moisture (%)</th>
                <th>Net Weight (kg)</th>
                <th>Total Cost</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($grainDeposits as $deposit)
                <tr>
                    <td>{{ $deposit->farmer->farmer_name ?? 'N/A' }}</td>
                    <td>{{ $deposit->grainType->grain_type_name ?? 'N/A' }}</td>
                    <td>{{ $deposit->siloBin->silo_bin_number ?? 'N/A' }}</td>
                    <td>{{ $deposit->moisture_percentage }}</td>
                    <td>{{ $deposit->net_weight_kg }}</td>
                    <td>{{ $deposit->total_storage_cost }}</td>
                    <td>
                        <a href="{{ route('grain-deposits.show', $deposit->id) }}">View</a>
                        <a href="{{ route('grain-deposits.edit', $deposit->id) }}">Edit</a>

                        <form action="{{ route('grain-deposits.destroy', $deposit->id) }}"
                              method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Delete this grain deposit?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No grain deposits found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
