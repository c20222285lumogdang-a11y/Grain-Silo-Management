<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grain Type Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4ec;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 { color: #315b35; }

        .add-btn, .edit-btn, .delete-btn {
            padding: 9px 13px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        .add-btn { background: #315b35; color: white; }
        .edit-btn { background: #e6a700; color: white; }
        .delete-btn { background: #c62828; color: white; }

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

        th { background: #315b35; color: white; }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .actions {
            display: flex;
            gap: 8px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Grain Type Management</h1>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('grain-types.create') }}" class="add-btn">
        + Add Grain Type
    </a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Grain Type</th>
                <th>Storage Fee per Ton</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($grainTypes as $grainType)
                <tr>
                    <td>{{ $grainType->id }}</td>
                    <td>{{ $grainType->grain_type }}</td>
                    <td>{{ number_format($grainType->storage_fee_per_ton, 2) }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('grain-types.edit', $grainType->id) }}"
                               class="edit-btn">Edit</a>

                            <form action="{{ route('grain-types.destroy', $grainType->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete this grain type?')">
                                @csrf
                                @method('DELETE')
                                <button class="delete-btn" type="submit">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;">
                        No grain types found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:20px;">
        {{ $grainTypes->links() }}
    </div>

</div>

</body>
</html>
