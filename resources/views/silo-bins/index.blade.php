<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Silo Bin Management</title>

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

        h1 {
            color: #315b35;
        }

        .add-btn {
            display: inline-block;
            background: #315b35;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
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

        tr:nth-child(even) {
            background: #f7f9f5;
        }

        .delete-btn {
            background: #c62828;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .empty {
            text-align: center;
            color: #777;
        }

        .pagination {
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Silo Bin Management</h1>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="success">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <a href="{{ route('silo-bins.create') }}" class="add-btn">
        + Add Silo Bin
    </a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Silo Bin Number</th>
                <th>Location</th>
                <th>Date Created</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($siloBins as $siloBin)
                <tr>
                    <td>{{ $siloBin->id }}</td>
                    <td>{{ $siloBin->silo_bin_number }}</td>
                    <td>{{ $siloBin->location ?? 'Not specified' }}</td>
                    <td>{{ $siloBin->created_at?->format('M d, Y') }}</td>

                    <td>
                        <form
                            action="{{ route('silo-bins.destroy', $siloBin->id) }}"
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this silo bin?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete-btn">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">
                        No silo bins found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $siloBins->links() }}
    </div>

</div>

</body>
</html>
