
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Monitoring</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            display: flex;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #172554;
            color: white;
            padding: 25px 20px;
        }

        .sidebar h2 {
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 10px;
            border-radius: 7px;
        }

        .sidebar a:hover {
            background: #2563eb;
        }

        .content {
            flex: 1;
            padding: 30px;
        }

        .header {
            margin-bottom: 25px;
        }

        .cards {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            flex: 1;
            box-shadow: 0 2px 8px #00000010;
        }

        .card h3 {
            color: #64748b;
            margin-bottom: 12px;
        }

        .card h1 {
            color: #1e40af;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #1e40af;
            color: white;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            background: #dbeafe;
            color: #1e40af;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>Monitoring</h2>
        <a href="/">Dashboard</a>
        <a href="/">Data Aktivitas</a>
        <a href="/">Laporan</a>
    </div>

    <div class="content">

        <div class="header">
            <h1>Dashboard Monitoring</h1>
            <p>Selamat datang di Sistem Monitoring</p>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Total Aktivitas</h3>
                <h1>{{ count($aktivitas) }}</h1>
            </div>

            <div class="card">
                <h3>Aktivitas Selesai</h3>
                <h1>{{ collect($aktivitas)->where('status', 'Selesai')->count() }}</h1>
            </div>

            <div class="card">
                <h3>Dalam Proses</h3>
                <h1>{{ collect($aktivitas)->where('status', 'Proses')->count() }}</h1>
            </div>
        </div>

        <h2 style="margin-bottom: 15px;">Data Aktivitas</h2>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Aktivitas</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @foreach($aktivitas as $index => $data)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $data['nama'] }}</td>
                    <td>{{ $data['tanggal'] }}</td>
                    <td><span class="status">{{ $data['status'] }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</body>
</html>
