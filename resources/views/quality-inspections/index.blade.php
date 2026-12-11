<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quality Inspections</title>

    <style>
        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f0f4ec;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px #0001;
        }

        h1 { color: #315b35; }

        .add, button, .action {
            display: inline-block;
            padding: 9px 14px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            background: #315b35;
        }

        .delete { background: #b42318; }
        .view { background: #2563a6; }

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

        .success { color: green; }
        .empty { text-align: center; padding: 20px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Quality Inspections</h1>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <a href="{{ route('quality-inspections.create') }}" class="add">
        + Add Quality Inspection
    </a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Deposit</th>
                <th>Farmer</th>
                <th>Grain Type</th>
                <th>Moisture (%)</th>
                <th>Inspection Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($inspections as $inspection)
                <tr>
                    <td>{{ $inspection->id }}</td>
                    <td>#{{ $inspection->grain_deposit_id }}</td>
                    <td>{{ $inspection->grainDeposit->farmer->farmer_name ?? 'Unknown' }}</td>
                    <td>{{ $inspection->grainDeposit->grainType->grain_type ?? 'Unknown' }}</td>
                    <td>{{ $inspection->moisture_percentage }}</td>
                    <td>{{ $inspection->inspection_date }}</td>
                    <td>{{ ucfirst($inspection->status) }}</td>
                    <td>
                        <a class="action view"
                           href="{{ route('quality-inspections.show', $inspection->id) }}">
                            View
                        </a>

                        <a class="action"
                           href="{{ route('quality-inspections.edit', $inspection->id) }}">
                            Edit
                        </a>

                        <form method="POST"
                              action="{{ route('quality-inspections.destroy', $inspection->id) }}"
                              style="display:inline;"
                              onsubmit="return confirm('Delete this inspection?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty">No quality inspections found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $inspections->links() }}
</div>

</body>
</html>
```