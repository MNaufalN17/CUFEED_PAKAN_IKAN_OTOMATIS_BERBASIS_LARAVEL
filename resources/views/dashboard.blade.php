<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --bg: #f4f7fb;
            --text: #0f172a;
            --muted: #64748b;
            --line: #e2e8f0;
            --white: #ffffff;
            --primary: #2563eb;
            --primary-soft: #dbeafe;
            --success: #16a34a;
            --warning: #d97706;
            --danger: #dc2626;
            --violet: #7c3aed;
            --cyan: #0891b2;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(59,130,246,0.12), transparent 30%),
                radial-gradient(circle at top right, rgba(124,58,237,0.10), transparent 28%),
                linear-gradient(180deg, #f8fbff 0%, var(--bg) 100%);
            color: var(--text);
        }

        .container {
            max-width: 1220px;
            margin: 0 auto;
            padding: 24px 18px 40px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .brand {
            color: var(--text);
        }

        .brand h1 {
            margin: 0;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -.4px;
        }

        .brand p {
            margin: 8px 0 0;
            font-size: 14px;
            color: var(--muted);
        }

        .navbar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .navbar a {
            text-decoration: none;
            color: #334155;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.7);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
            padding: 10px 14px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 700;
            transition: .2s ease;
        }

        .navbar a:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(37, 99, 235, 0.12);
        }

        .navbar a.active {
            color: #fff;
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            border-color: transparent;
        }

        .hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 45%, #7c3aed 100%);
            color: #fff;
            border-radius: 24px;
            padding: 30px 28px;
            margin-bottom: 22px;
            box-shadow: 0 18px 50px rgba(79, 70, 229, 0.22);
        }

        .hero::before {
            content: "";
            position: absolute;
            right: -40px;
            top: -40px;
            width: 180px;
            height: 180px;
            background: rgba(255,255,255,0.10);
            border-radius: 50%;
        }

        .hero::after {
            content: "";
            position: absolute;
            right: 80px;
            bottom: -60px;
            width: 180px;
            height: 180px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
        }

        .hero h2 {
            position: relative;
            margin: 0 0 10px;
            font-size: 28px;
            font-weight: 800;
        }

        .hero p {
            position: relative;
            margin: 0;
            max-width: 720px;
            line-height: 1.7;
            font-size: 15px;
            color: rgba(255,255,255,0.92);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 16px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: rgba(255,255,255,0.82);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.75);
            border-radius: 20px;
            padding: 18px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
        }

        .stat-card.primary {
            background: linear-gradient(135deg, #eff6ff 0%, #eef2ff 100%);
        }

        .stat-card.green {
            background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 100%);
        }

        .stat-card.orange {
            background: linear-gradient(135deg, #fff7ed 0%, #fffbeb 100%);
        }

        .stat-card.violet {
            background: linear-gradient(135deg, #f5f3ff 0%, #eef2ff 100%);
        }

        .stat-card.cyan {
            background: linear-gradient(135deg, #ecfeff 0%, #f0f9ff 100%);
        }

        .stat-card.red {
            background: linear-gradient(135deg, #fef2f2 0%, #fff7ed 100%);
        }

        .stat-card .title {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 10px;
            font-weight: 700;
        }

        .stat-card .value {
            font-size: 30px;
            font-weight: 800;
            color: var(--text);
            line-height: 1;
        }

        .grid-main {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 18px;
            margin-bottom: 22px;
        }

        .grid-bottom {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .card {
            background: rgba(255,255,255,0.88);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.75);
            border-radius: 24px;
            padding: 22px;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
        }

        .card-header h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            color: var(--text);
        }

        .card-header p {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .card-header a {
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            color: var(--primary);
        }

        .telemetry-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .telemetry-item {
            border-radius: 18px;
            padding: 16px;
            border: 1px solid #e5edf7;
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        }

        .telemetry-item .label {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 8px;
            font-weight: 700;
        }

        .telemetry-item .value {
            font-size: 16px;
            font-weight: 800;
            color: var(--text);
            line-height: 1.5;
            word-break: break-word;
        }

        .menu-list {
            display: grid;
            gap: 10px;
        }

        .menu-list a {
            text-decoration: none;
            color: var(--text);
            font-weight: 700;
            border-radius: 16px;
            padding: 14px 16px;
            background: linear-gradient(135deg, #ffffff 0%, #f8fbff 100%);
            border: 1px solid #e5edf7;
            transition: .2s ease;
        }

        .menu-list a:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.08);
        }

        .badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .2px;
        }

        .badge-green {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #166534;
        }

        .badge-yellow {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #92400e;
        }

        .badge-red {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
        }

        .badge-blue {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            color: #1d4ed8;
        }

        .badge-gray {
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
            color: #334155;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            padding: 12px 10px;
            border-bottom: 1px solid #edf2f7;
            text-align: left;
            font-size: 14px;
        }

        table th {
            color: var(--muted);
            font-weight: 800;
            background: #f8fafc;
        }

        table tr:last-child td {
            border-bottom: none;
        }

        .empty-box {
            padding: 18px;
            border-radius: 16px;
            color: var(--muted);
            border: 1px dashed #cbd5e1;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        }

        @media (max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(3, 1fr);
            }

            .telemetry-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 900px) {
            .grid-main,
            .grid-bottom {
                grid-template-columns: 1fr;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .stats,
            .telemetry-grid {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 16px 14px 28px;
            }

            .hero {
                padding: 24px 20px;
            }

            .hero h2 {
                font-size: 24px;
            }

            .brand h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <div class="brand">
                <h1>Dashboard</h1>
                <p>Gambaran singkat kondisi perangkat dan aktivitas terbaru.</p>
            </div>

            <div class="navbar">
                <a href="{{ route('dashboard') }}" class="active">Dashboard</a>
                <a href="{{ route('monitoring') }}">Monitoring</a>
                <a href="{{ route('devices.index') }}">Perangkat</a>
                <a href="{{ route('schedules.index') }}">Jadwal</a>
                <a href="{{ route('feed-commands.index') }}">Perintah</a>
                <a href="{{ route('feed-logs.index') }}">Riwayat</a>
            </div>
        </div>

        <div class="hero">
            <h2>Selamat datang</h2>
            <p>
                Semua informasi utama ditampilkan di sini agar kondisi perangkat,
                perintah yang masih berjalan, dan riwayat pemberian pakan bisa
                dipantau dengan cepat.
            </p>
        </div>

        <div class="stats">
            <div class="stat-card primary">
                <div class="title">Perangkat</div>
                <div class="value">{{ $deviceCount }}</div>
            </div>

            <div class="stat-card green">
                <div class="title">Perangkat aktif</div>
                <div class="value">{{ $activeDeviceCount }}</div>
            </div>

            <div class="stat-card cyan">
                <div class="title">Perangkat online</div>
                <div class="value">{{ $onlineDeviceCount }}</div>
            </div>

            <div class="stat-card violet">
                <div class="title">Jadwal</div>
                <div class="value">{{ $scheduleCount }}</div>
            </div>

            <div class="stat-card orange">
                <div class="title">Perintah menunggu</div>
                <div class="value">{{ $pendingCommandCount }}</div>
            </div>

            <div class="stat-card red">
                <div class="title">Riwayat pakan</div>
                <div class="value">{{ $feedLogCount }}</div>
            </div>
        </div>

        <div class="grid-main">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3>Status terbaru</h3>
                        <p>Data terakhir yang dikirim perangkat.</p>
                    </div>
                </div>

                @if($latestTelemetry)
                    <div class="telemetry-grid">
                        <div class="telemetry-item">
                            <div class="label">Perangkat</div>
                            <div class="value">{{ $latestTelemetry->device->name ?? '-' }}</div>
                        </div>

                        <div class="telemetry-item">
                            <div class="label">Kondisi air</div>
                            <div class="value">
                                <span class="badge {{ $latestTelemetry->water_status === 'NORMAL' ? 'badge-green' : 'badge-yellow' }}">
                                    {{ $latestTelemetry->water_status }}
                                </span>
                            </div>
                        </div>

                        <div class="telemetry-item">
                            <div class="label">Kondisi alat</div>
                            <div class="value">
                                <span class="badge {{ $latestTelemetry->system_status === 'ONLINE' ? 'badge-green' : 'badge-red' }}">
                                    {{ $latestTelemetry->system_status }}
                                </span>
                            </div>
                        </div>

                        <div class="telemetry-item">
                            <div class="label">Servo</div>
                            <div class="value">
                                <span class="badge {{ $latestTelemetry->servo_status === 'BUKA' ? 'badge-blue' : 'badge-gray' }}">
                                    {{ $latestTelemetry->servo_status }}
                                </span>
                            </div>
                        </div>

                        <div class="telemetry-item">
                            <div class="label">Nilai sensor</div>
                            <div class="value">{{ $latestTelemetry->water_value }}</div>
                        </div>

                        <div class="telemetry-item">
                            <div class="label">Waktu kirim</div>
                            <div class="value">{{ $latestTelemetry->sent_at }}</div>
                        </div>
                    </div>
                @else
                    <div class="empty-box">Belum ada data yang masuk.</div>
                @endif
            </div>

            <div class="card">
                <div class="card-header">
                    <div>
                        <h3>Menu</h3>
                        <p>Akses halaman utama.</p>
                    </div>
                </div>

                <div class="menu-list">
                    <a href="{{ route('monitoring') }}">Lihat monitoring</a>
                    <a href="{{ route('devices.index') }}">Kelola perangkat</a>
                    <a href="{{ route('schedules.index') }}">Atur jadwal pakan</a>
                    <a href="{{ route('feed-commands.index') }}">Lihat perintah</a>
                    <a href="{{ route('feed-logs.index') }}">Lihat riwayat</a>
                </div>
            </div>
        </div>

        <div class="grid-bottom">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3>Perintah terbaru</h3>
                        <p>Beberapa perintah terakhir yang tercatat.</p>
                    </div>
                    <a href="{{ route('feed-commands.index') }}">Lihat semua</a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Perangkat</th>
                            <th>Sumber</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestCommands as $command)
                            <tr>
                                <td><strong>{{ $command->id }}</strong></td>
                                <td>{{ $command->device->name ?? '-' }}</td>
                                <td>{{ $command->source }}</td>
                                <td>
                                    <span class="badge
                                        {{ $command->status === 'executed' ? 'badge-green' : ($command->status === 'pending' ? 'badge-yellow' : ($command->status === 'failed' ? 'badge-red' : 'badge-blue')) }}">
                                        {{ $command->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">Belum ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card">
                <div class="card-header">
                    <div>
                        <h3>Riwayat terbaru</h3>
                        <p>Catatan pemberian pakan terakhir.</p>
                    </div>
                    <a href="{{ route('feed-logs.index') }}">Lihat semua</a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Perangkat</th>
                            <th>Sumber</th>
                            <th>Hasil</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestLogs as $log)
                            <tr>
                                <td><strong>{{ $log->id }}</strong></td>
                                <td>{{ $log->device->name ?? '-' }}</td>
                                <td>{{ $log->source }}</td>
                                <td>
                                    <span class="badge {{ $log->result === 'success' ? 'badge-green' : 'badge-red' }}">
                                        {{ $log->result }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">Belum ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>