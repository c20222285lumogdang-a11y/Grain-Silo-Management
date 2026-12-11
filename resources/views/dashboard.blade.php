<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Grain Silo Management Dashboard</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            color: #1f2937;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #14532d;
            color: white;
            padding: 25px 15px;
        }

        .sidebar h2 {
            font-size: 21px;
            margin: 0 10px 35px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px 15px;
            margin-bottom: 8px;
            border-radius: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #166534;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .welcome {
            background: linear-gradient(120deg, #166534, #22a06b);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 2px 8px #00000010;
        }

        .card p {
            color: #64748b;
        }

        .card h2 {
            font-size: 30px;
            margin: 12px 0 0;
            color: #14532d;
        }

        .management {
            margin-top: 30px;
        }

        .management-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .management-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 2px 8px #00000010;
        }

        .management-card h3 {
            margin-top: 0;
            color: #14532d;
        }

        .management-card p {
            color: #64748b;
            line-height: 1.5;
        }

        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        .action-buttons a {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 7px;
            background: #166534;
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .action-buttons a:hover {
            background: #14532d;
        }

        .logout {
            margin-top: 30px;
            width: 100%;
            padding: 13px;
            border: 0;
            border-radius: 8px;
            background: #dc2626;
            color: white;
            cursor: pointer;
        }

        @media (max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }

            .cards,
            .management-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <h2>🌾 Grain Silo System</h2>

        <a href="{{ route('dashboard') }}" class="active">
            🏠 Dashboard
        </a>

        <a href="{{ route('farmers.index') }}">
            👨‍🌾 Farmer Management
        </a>

        <a href="{{ route('grain-types.index') }}">
            🌱 Grain Types
        </a>

        <a href="{{ route('grain-deposits.index') }}">
            🌾 Grain Deposits
        </a>

        <a href="{{ route('silo-bins.index') }}">
            🏢 Silo Bin Management
        </a>

        <a href="{{ route('quality-inspections.index') }}">
            📋 Quality Inspections
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="logout">
                Logout
            </button>
        </form>

    </aside>

    <main class="main">

        <section class="welcome">
            <h1>Welcome to Your Dashboard!</h1>

            <p>Regional Agricultural Grain Silo Storage & Quality Log</p>

            <p>Manage farmers, grain deposits, storage bins, and grain quality.</p>
        </section>

        <h2>Dashboard Overview</h2>

        <section class="cards">

            <div class="card">
                <p>Total Farmers</p>
                <h2>{{ \App\Models\Farmer::count() }}</h2>
            </div>

            <div class="card">
                <p>Total Grain Types</p>
                <h2>{{ \App\Models\GrainType::count() }}</h2>
            </div>

            <div class="card">
                <p>Total Grain Deposits</p>
                <h2>{{ \App\Models\GrainDeposit::count() }}</h2>
            </div>

            <div class="card">
                <p>Total Silo Bins</p>
                <h2>{{ \App\Models\SiloBin::count() }}</h2>
            </div>

            <div class="card">
                <p>Quality Inspections</p>
                <h2>{{ \App\Models\QualityInspection::count() }}</h2>
            </div>

        </section>

        <section class="management">

            <h2>Management</h2>

            <div class="management-grid">

                <!-- FARMERS -->
                <div class="management-card">
                    <h3>👨‍🌾 Farmer Management</h3>

                    <p>Add new farmers and manage their information.</p>

                    <div class="action-buttons">
                        <a href="{{ route('farmers.index') }}">
                            View Farmers
                        </a>

                        <a href="{{ route('farmers.create') }}">
                            + Add Farmer
                        </a>
                    </div>
                </div>

                <!-- GRAIN TYPES -->
                <div class="management-card">
                    <h3>🌱 Grain Types</h3>

                    <p>Manage grain types and their storage fees.</p>

                    <div class="action-buttons">
                        <a href="{{ route('grain-types.index') }}">
                            View Grain Types
                        </a>

                        <a href="{{ route('grain-types.create') }}">
                            + Add Grain Type
                        </a>
                    </div>
                </div>

                <!-- GRAIN DEPOSITS -->
                <div class="management-card">
                    <h3>🌾 Grain Deposits</h3>

                    <p>Register new grain deposits and manage stored grains.</p>

                    <div class="action-buttons">
                        <a href="{{ route('grain-deposits.index') }}">
                            View Deposits
                        </a>

                        <a href="{{ route('grain-deposits.create') }}">
                            + Add Deposit
                        </a>
                    </div>
                </div>

                <!-- SILO BINS -->
                <div class="management-card">
                    <h3>🏢 Silo Bin Management</h3>

                    <p>Manage silo bins and their locations.</p>

                    <div class="action-buttons">
                        <a href="{{ route('silo-bins.index') }}">
                            View Silo Bins
                        </a>

                        <a href="{{ route('silo-bins.create') }}">
                            + Add Silo Bin
                        </a>
                    </div>
                </div>

                <!-- QUALITY INSPECTIONS -->
                <div class="management-card">
                    <h3>📋 Quality Inspections</h3>

                    <p>Record and manage grain quality inspection results.</p>

                    <div class="action-buttons">
                        <a href="{{ route('quality-inspections.index') }}">
                            View Inspections
                        </a>

                        <a href="{{ route('quality-inspections.create') }}">
                            + Add Inspection
                        </a>
                    </div>
                </div>

            </div>

        </section>

    </main>

</body>
</html>
