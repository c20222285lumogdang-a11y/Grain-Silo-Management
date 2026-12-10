<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmers - Grain Silo Management</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4ec;
            margin: 0;
            padding: 30px;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 1000px;
            margin: auto;
        }

        h1 {
            color: #315b35;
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
            display: inline-block;
            padding: 9px 13px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            margin: 2px;
        }

        .add {
            background: #315b35;
            color: white;
        }

        .view {
            background: #2874a6;
            color: white;
        }

        .edit {
            background: #d68910;
            color: white;
        }

        .delete {
            background: #c0392b;
            color: white;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Farmers Management</h1>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    <a href="{{ route('farmers.create') }}" class="add">
        + Add Farmer
    </a>

    <a href="{{ route('dashboard') }}" class="add">
        Back to Dashboard
    </a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Farmer Name</th>
                <th>Cooperative ID</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($farmers as $farmer)
                <tr>
                    <td>{{ $farmer->id }}</td>
                    <td>{{ $farmer->farmer_name }}</td>
                    <td>{{ $farmer->farmer_coop_id }}</td>

                    <td>
                        <a href="{{ route('farmers.show', $farmer->id) }}"
                           class="view">View</a>

                        <a href="{{ route('farmers.edit', $farmer->id) }}"
                           class="edit">Edit</a>

                        <form action="{{ route('farmers.destroy', $farmer->id) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete"
                                onclick="return confirm('Delete this farmer?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No farmers registered yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
