<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grain Silo Management Dashboard</title>
<<<<<<< HEAD
    <style>
        * { box-sizing: border-box; }
=======

    <style>
        * { box-sizing: border-box; }

>>>>>>> 32205a5 (deployment)
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            color: #1f2937;
        }
<<<<<<< HEAD
=======

>>>>>>> 32205a5 (deployment)
        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #14532d;
            color: white;
            padding: 25px 15px;
        }
<<<<<<< HEAD
        .sidebar h2 { margin: 0 10px 35px; font-size: 21px; }
=======

        .sidebar h2 {
            font-size: 21px;
            margin: 0 10px 35px;
        }

>>>>>>> 32205a5 (deployment)
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px 15px;
            margin-bottom: 8px;
            border-radius: 8px;
        }
<<<<<<< HEAD
        .sidebar a:hover, .sidebar a.active { background: #166534; }
        .main { margin-left: 250px; padding: 30px; }
=======

        .sidebar a:hover, .sidebar a.active {
            background: #166534;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

>>>>>>> 32205a5 (deployment)
        .welcome {
            background: linear-gradient(120deg, #166534, #22a06b);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 25px;
        }
<<<<<<< HEAD
=======

>>>>>>> 32205a5 (deployment)
        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }
<<<<<<< HEAD
=======

>>>>>>> 32205a5 (deployment)
        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 2px 8px #00000010;
        }
<<<<<<< HEAD
        .card h2 { font-size: 30px; margin: 12px 0 0; }
=======

        .card h2 {
            font-size: 30px;
            margin: 12px 0 0;
        }

>>>>>>> 32205a5 (deployment)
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
<<<<<<< HEAD
=======

>>>>>>> 32205a5 (deployment)
        @media (max-width: 900px) {
            .cards { grid-template-columns: repeat(2, 1fr); }
            .sidebar { width: 190px; }
            .main { margin-left: 190px; }
        }
<<<<<<< HEAD
        @media (max-width: 600px) {
            .sidebar { position: relative; width: 100%; height: auto; }
=======

        @media (max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }
>>>>>>> 32205a5 (deployment)
            .main { margin-left: 0; padding: 15px; }
            .cards { grid-template-columns: 1fr; }
        }
    </style>
</head>
<<<<<<< HEAD
<body>
    <aside class="sidebar">
        <h2>🌾 Grain Silo System</h2>
=======

<body>

    <aside class="sidebar">
        <h2>🌾 Grain Silo System</h2>

>>>>>>> 32205a5 (deployment)
        <a href="{{ route('dashboard') }}" class="active">🏠 Dashboard</a>
        <a href="{{ route('farmers.index') }}">👨‍🌾 Farmer Management</a>
        <a href="{{ route('grain-deposits.index') }}">🌾 Grain Deposits</a>
        <a href="{{ route('quality-inspections.index') }}">📋 Quality Inspections</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout">Logout</button>
        </form>
    </aside>

    <main class="main">
<<<<<<< HEAD
        <section class="welcome">
            <h1>Welcome to Your Dashboard!</h1>
            <p>Regional Agricultural Grain Silo Storage & Quality Log</p>
            <p>Manage farmers, grain deposits, silo bins, and grain quality.</p>
=======

        <section class="welcome">
            <h1>Welcome to Your Dashboard!</h1>
            <p>Regional Agricultural Grain Silo Storage & Quality Log</p>
            <p>Manage farmers, grain deposits, storage bins, and grain quality.</p>
>>>>>>> 32205a5 (deployment)
        </section>

        <h2>Dashboard Overview</h2>

        <section class="cards">
<<<<<<< HEAD
=======

>>>>>>> 32205a5 (deployment)
            <div class="card">
                <p>Total Farmers</p>
                <h2>{{ \App\Models\Farmer::count() }}</h2>
            </div>
<<<<<<< HEAD
=======

>>>>>>> 32205a5 (deployment)
            <div class="card">
                <p>Total Grain Deposits</p>
                <h2>{{ \App\Models\GrainDeposit::count() }}</h2>
            </div>
<<<<<<< HEAD
=======

>>>>>>> 32205a5 (deployment)
            <div class="card">
                <p>Total Silo Bins</p>
                <h2>{{ \App\Models\SiloBin::count() }}</h2>
            </div>
<<<<<<< HEAD
=======

>>>>>>> 32205a5 (deployment)
            <div class="card">
                <p>Quality Inspections</p>
                <h2>{{ \App\Models\QualityInspection::count() }}</h2>
            </div>
<<<<<<< HEAD
        </section>
    </main>
=======

        </section>

    </main>

>>>>>>> 32205a5 (deployment)
</body>
</html>
