<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perintah Pakan</title>
    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --bg: #f4f7fb;
            --text: #0f172a;
            --muted: #64748b;
            --primary: #2563eb;
            --success: #16a34a;
            --warning: #d97706;
            --danger: #dc2626;
            --violet: #7c3aed;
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
            max-width: 760px;
            line-height: 1.7;
            font-size: 15px;
            color: rgba(255,255,255,0.92);
        }

        .card {
            background: rgba(255,255,255,0.88);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.75);
            border-radius: 24px;
            padding: 22px;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .header h3 {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
        }

        .header p {
            margin: 6px 0 0;
            font-size: 14px;
            color: var(--muted);
        }

        .filters {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 18px;
        }

        select,
        button {
            padding: 11px 12px;
            border-radius: 12px;
            border: 1px solid #d6deea;
            font-size: 14px;
            background: #fff;
        }

        button {
            border: none;
            cursor: pointer;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.18);
        }

        .table-wrap {
            overflow-x: auto;
            border-radius: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #edf2f7;
            text-align: left;
            vertical-align: top;
            font-size: 14px;
        }

        th {
            color: var(--muted);
            font-weight: 800;
            background: #f8fafc;
        }

        table tr:last-child td {
            border-bottom: none;
        }

        .main-text {
            font-weight: 700;
            color: var(--text);
        }

        .sub-text {
            color: var(--muted);
            line-height: 1.6;
        }

        .badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .2px;
            margin-right: 6px;
            margin-bottom: 6px;
        }

        .badge-blue {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            color: #1d4ed8;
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

        .badge-gray {
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
            color: #334155;
        }

        .empty-box {
            padding: 18px;
            border-radius: 16px;
            color: var(--muted);
            border: 1px dashed #cbd5e1;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        }

        .custom-pagination {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .page-btn {
            text-decoration: none;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.18);
        }

        .page-btn.disabled {
            background: #cbd5e1;
            color: #475569;
            box-shadow: none;
        }

        .page-info {
            font-size: 14px;
            font-weight: 700;
            color: #334155;
            padding: 10px 14px;
            border-radius: 12px;
            background: rgba(255,255,255,0.85);
            border: 1px solid rgba(255,255,255,0.7);
        }

        @media (max-width: 960px) {
            .filters {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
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
            <h1>Perintah</h1>
            <p>Daftar perintah pakan yang pernah dibuat dan diproses.</p>
        </div>

        <div class="navbar">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('monitoring') }}">Monitoring</a>
            <a href="{{ route('devices.index') }}">Perangkat</a>
            <a href="{{ route('schedules.index') }}">Jadwal</a>
            <a href="{{ route('feed-commands.index') }}" class="active">Perintah</a>
            <a href="{{ route('feed-logs.index') }}">Riwayat</a>
        </div>
    </div>

    <div class="hero">
        <h2>Perintah pakan</h2>
        <p>
            Halaman ini menampilkan daftar perintah yang dibuat dari dashboard,
            jadwal, atau tombol manual. Anda juga bisa menyaring data agar lebih mudah ditinjau.
        </p>
    </div>

    <div class="card">
        <div class="header">
            <div>
                <h3>Daftar perintah</h3>
                <p>Gunakan penyaring untuk melihat data yang lebih spesifik.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('feed-commands.index') }}" class="filters">
            <select name="device_id">
                <option value="">Semua perangkat</option>
                @foreach($devices as $device)
                    <option value="{{ $device->id }}" @selected(request('device_id') == $device->id)>
                        {{ $device->name }}
                    </option>
                @endforeach
            </select>

            <select name="status">
                <option value="">Semua status</option>
                <option value="pending" @selected(request('status') == 'pending')>pending</option>
                <option value="sent" @selected(request('status') == 'sent')>sent</option>
                <option value="executed" @selected(request('status') == 'executed')>executed</option>
                <option value="failed" @selected(request('status') == 'failed')>failed</option>
            </select>

            <select name="source">
                <option value="">Semua sumber</option>
                <option value="schedule" @selected(request('source') == 'schedule')>jadwal</option>
                <option value="dashboard" @selected(request('source') == 'dashboard')>dashboard</option>
                <option value="button" @selected(request('source') == 'button')>tombol</option>
            </select>

            <button type="submit">Terapkan</button>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Perangkat</th>
                    <th>Jadwal</th>
                    <th>Jenis</th>
                    <th>Sumber</th>
                    <th>Waktu rencana</th>
                    <th>Status</th>
                    <th>Waktu eksekusi</th>
                    <th>Catatan</th>
                </tr>
                </thead>
                <tbody>
                @forelse($commands as $command)
                    <tr>
                        <td class="main-text">{{ $command->id }}</td>
                        <td>{{ $command->device->name ?? '-' }}</td>
                        <td>{{ $command->schedule->name ?? '-' }}</td>
                        <td>
                            <span class="badge badge-blue">{{ $command->command_type }}</span>
                        </td>
                        <td>
                            <span class="badge badge-gray">
                                {{ $command->source === 'schedule' ? 'jadwal' : ($command->source === 'dashboard' ? 'dashboard' : 'tombol') }}
                            </span>
                        </td>
                        <td>{{ $command->scheduled_for ?? '-' }}</td>
                        <td>
                            <span class="badge
                                {{ $command->status === 'executed' ? 'badge-green' : ($command->status === 'pending' ? 'badge-yellow' : ($command->status === 'failed' ? 'badge-red' : 'badge-blue')) }}">
                                {{ $command->status }}
                            </span>
                        </td>
                        <td>{{ $command->executed_at ?? '-' }}</td>
                        <td class="sub-text">{{ $command->notes ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">Belum ada perintah pakan.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($commands->hasPages())
            <div class="custom-pagination">
                @if ($commands->onFirstPage())
                    <span class="page-btn disabled">Sebelumnya</span>
                @else
                    <a class="page-btn" href="{{ $commands->previousPageUrl() }}">Sebelumnya</a>
                @endif

                <span class="page-info">
                    Halaman {{ $commands->currentPage() }} dari {{ $commands->lastPage() }}
                </span>

                @if ($commands->hasMorePages())
                    <a class="page-btn" href="{{ $commands->nextPageUrl() }}">Berikutnya</a>
                @else
                    <span class="page-btn disabled">Berikutnya</span>
                @endif
            </div>
        @endif
    </div>
</div>
</body>
</html>