<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perangkat</title>
    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --bg: #f4f7fb;
            --text: #0f172a;
            --muted: #64748b;
            --line: #e2e8f0;
            --primary: #2563eb;
            --success: #16a34a;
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
            background: linear-gradient(135deg, #2563eb 0%, #0ea5e9 45%, #7c3aed 100%);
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

        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            cursor: pointer;
            padding: 11px 16px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            color: #fff;
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.18);
        }

        .btn-small {
            border: none;
            cursor: pointer;
            padding: 9px 12px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13px;
            color: #fff;
            background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);
        }

        .success {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #166534;
            padding: 12px 14px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-weight: 700;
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

        .badge-gray {
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
            color: #334155;
        }

        .table-wrap {
            overflow-x: auto;
            border-radius: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        table th,
        table td {
            padding: 14px 12px;
            border-bottom: 1px solid #edf2f7;
            text-align: left;
            vertical-align: middle;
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

        .device-name {
            font-weight: 700;
            color: var(--text);
        }

        .soft-text {
            color: var(--muted);
        }

        .empty-box {
            padding: 18px;
            border-radius: 16px;
            color: var(--muted);
            border: 1px dashed #cbd5e1;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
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
                <h1>Perangkat</h1>
                <p>Daftar perangkat yang terhubung dan siap dipantau.</p>
            </div>

            <div class="navbar">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('monitoring') }}">Monitoring</a>
                <a href="{{ route('devices.index') }}" class="active">Perangkat</a>
                <a href="{{ route('schedules.index') }}">Jadwal</a>
                <a href="{{ route('feed-commands.index') }}">Perintah</a>
                <a href="{{ route('feed-logs.index') }}">Riwayat</a>
            </div>
        </div>

        <div class="hero">
            <h2>Kelola perangkat</h2>
            <p>
                Halaman ini menampilkan daftar perangkat yang sudah terdaftar,
                statusnya, serta akses cepat untuk menjalankan pakan secara manual.
            </p>
        </div>

        <div class="card">
            <div class="header">
                <div>
                    <h3>Daftar perangkat</h3>
                    <p>Lihat informasi perangkat dan lakukan aksi cepat bila diperlukan.</p>
                </div>

                <a href="{{ route('devices.create') }}" class="btn">+ Tambah perangkat</a>
            </div>

            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @if($devices->count())
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Kode</th>
                                <th>Token</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Terakhir aktif</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($devices as $index => $device)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="device-name">{{ $device->name }}</td>
                                    <td>{{ $device->device_code }}</td>
                                    <td class="soft-text">{{ $device->api_token }}</td>
                                    <td>{{ $device->location ?? '-' }}</td>
                                    <td>
                                        <span class="badge {{ $device->is_active ? 'badge-green' : 'badge-gray' }}">
                                            {{ $device->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td>{{ $device->last_seen_at ?? '-' }}</td>
                                    <td>
                                        <form action="{{ route('feed-commands.manual') }}" method="POST" style="display:inline;">
                                            @csrf
                                            <input type="hidden" name="device_id" value="{{ $device->id }}">
                                            <button type="submit" class="btn-small">Beri pakan</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-box">Belum ada perangkat yang ditambahkan.</div>
            @endif
        </div>
    </div>
</body>
</html>