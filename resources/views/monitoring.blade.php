<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring</title>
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
            background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 45%, #7c3aed 100%);
            color: #fff;
            border-radius: 24px;
            padding: 30px 28px;
            margin-bottom: 22px;
            box-shadow: 0 18px 50px rgba(37, 99, 235, 0.18);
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
            grid-template-columns: repeat(3, 1fr);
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

        .stat-card.cyan {
            background: linear-gradient(135deg, #ecfeff 0%, #f0f9ff 100%);
        }

        .stat-card.violet {
            background: linear-gradient(135deg, #f5f3ff 0%, #eef2ff 100%);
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

        .layout {
            display: grid;
            grid-template-columns: 1.2fr 1.8fr;
            gap: 18px;
            margin-bottom: 22px;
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

        .summary-list {
            display: grid;
            gap: 12px;
        }

        .summary-item {
            border-radius: 18px;
            padding: 16px;
            border: 1px solid #e5edf7;
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        }

        .summary-item .label {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 8px;
            font-weight: 700;
        }

        .summary-item .value {
            font-size: 16px;
            font-weight: 800;
            color: var(--text);
            line-height: 1.5;
            word-break: break-word;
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
            vertical-align: top;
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

        @media (max-width: 980px) {
            .layout {
                grid-template-columns: 1fr;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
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

            table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <div class="brand">
                <h1>Monitoring</h1>
                <p>Ringkasan data terakhir dari perangkat yang aktif.</p>
            </div>

            <div class="navbar">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('monitoring') }}" class="active">Monitoring</a>
                <a href="{{ route('devices.index') }}">Perangkat</a>
                <a href="{{ route('schedules.index') }}">Jadwal</a>
                <a href="{{ route('feed-commands.index') }}">Perintah</a>
                <a href="{{ route('feed-logs.index') }}">Riwayat</a>
            </div>
        </div>

        <div class="hero">
            <h2>Pantau kondisi terbaru</h2>
            <p>
                Data terakhir yang dikirim perangkat
            </p>
        </div>

        <div class="stats">
            <div class="stat-card primary">
                <div class="title">Perangkat</div>
                <div class="value">{{ $deviceCount }}</div>
            </div>

            <div class="stat-card cyan">
                <div class="title">Total data masuk</div>
                <div class="value">{{ $telemetryCount }}</div>
            </div>

            <div class="stat-card violet">
                <div class="title">Data terakhir</div>
                <div class="value">{{ $latestTelemetry?->water_value ?? '-' }}</div>
            </div>
        </div>

        <div class="layout">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3>Data terbaru</h3>
                        <p>Informasi terakhir yang diterima dari perangkat.</p>
                    </div>
                </div>

                @if ($latestTelemetry)
                    <div class="summary-list">
                        <div class="summary-item">
                            <div class="label">Perangkat</div>
                            <div class="value">{{ $latestTelemetry->device->name ?? '-' }}</div>
                        </div>

                        <div class="summary-item">
                            <div class="label">Nilai sensor</div>
                            <div class="value">{{ $latestTelemetry->water_value }}</div>
                        </div>

                        <div class="summary-item">
                            <div class="label">Kondisi air</div>
                            <div class="value">
                                <span class="badge {{ $latestTelemetry->water_status === 'NORMAL' ? 'badge-green' : 'badge-yellow' }}">
                                    {{ $latestTelemetry->water_status }}
                                </span>
                            </div>
                        </div>

                        <div class="summary-item">
                            <div class="label">Servo</div>
                            <div class="value">
                                <span class="badge {{ $latestTelemetry->servo_status === 'BUKA' ? 'badge-blue' : 'badge-gray' }}">
                                    {{ $latestTelemetry->servo_status }}
                                </span>
                            </div>
                        </div>

                        <div class="summary-item">
                            <div class="label">Kondisi alat</div>
                            <div class="value">
                                <span class="badge {{ $latestTelemetry->system_status === 'ONLINE' ? 'badge-green' : 'badge-red' }}">
                                    {{ $latestTelemetry->system_status }}
                                </span>
                            </div>
                        </div>

                        <div class="summary-item">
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
                        <h3>Riwayat singkat</h3>
                        <p>Sepuluh data terakhir yang tersimpan.</p>
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Perangkat</th>
                            <th>Nilai</th>
                            <th>Kondisi air</th>
                            <th>Servo</th>
                            <th>Kondisi alat</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestTelemetries as $index => $telemetry)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $telemetry->device->name ?? '-' }}</td>
                                <td>{{ $telemetry->water_value }}</td>
                                <td>
                                    <span class="badge {{ $telemetry->water_status === 'NORMAL' ? 'badge-green' : 'badge-yellow' }}">
                                        {{ $telemetry->water_status }}
                                    </span>
                                </td>
                                <td>{{ $telemetry->servo_status }}</td>
                                <td>
                                    <span class="badge {{ $telemetry->system_status === 'ONLINE' ? 'badge-green' : 'badge-red' }}">
                                        {{ $telemetry->system_status }}
                                    </span>
                                </td>
                                <td>{{ $telemetry->sent_at }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">Belum ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>