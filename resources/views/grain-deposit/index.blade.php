<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Grain Deposits - Grain Silo Management</title>
    <style>
        body { font-family: Arial; background: #f0f4ec; padding: 30px; }
        .container { background: white; padding: 25px; border-radius: 10px; }
        h1 { color: #315b35; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #315b35; color: white; }
        a, button { padding: 9px 12px; border: none; border-radius: 5px; text-decoration: none; cursor: pointer; margin: 2px; }
        .add { background: #315b35; color: white; }
        .view { background: #2874a6; color: white; }
        .edit { background: #d68910; color: white; }
        .delete { background: #c0392b; color: white; }
        .success { color: green; }
    </style>
</head>
<body>

<div class="container">

    <h1>Grain Deposit Management</h1>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    <a href="{{ route('grain-deposits.create') }}" class="add">
        + Add Grain Deposit
    </a>

    <a href="{{ route('dashboard') }}" class="add">
        Back to Dashboard
    </a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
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
            @forelse($grainDeposits as $deposit)
                <tr>
                    <td>{{ $deposit->id }}</td>
                    <td>{{ $deposit->farmer->farmer_name ?? 'N/A' }}</td>
                    <td>{{ $deposit->grainType->grain_type_name ?? 'N/A' }}</td>
                    <td>{{ $deposit->siloBin->silo_bin_number ?? 'N/A' }}</td>
                    <td>{{ $deposit->moisture_percentage }}</td>
                    <td>{{ $deposit->net_weight_kg }}</td>
                    <td>{{ number_format($deposit->total_storage_cost, 2) }}</td>

                    <td>
                        <a class="view"
                           href="{{ route('grain-deposits.show', $deposit->id) }}">
                            View
                        </a>

                        <a class="edit"
                           href="{{ route('grain-deposits.edit', $deposit->id) }}">
                            Edit
                        </a>

                        <form action="{{ route('grain-deposits.destroy', $deposit->id) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button class="delete" type="submit"
                                onclick="return confirm('Delete this grain deposit?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No grain deposits recorded yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
