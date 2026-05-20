<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Pakan</title>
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

        .btn:hover {
            transform: translateY(-1px);
        }

        .success {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #166534;
            padding: 12px 14px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-weight: 700;
        }

        .table-wrap {
            overflow-x: auto;
            border-radius: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 980px;
        }

        table th,
        table td {
            padding: 14px 12px;
            border-bottom: 1px solid #edf2f7;
            text-align: left;
            vertical-align: top;
            font-size: 14px;
        }

        table th {
            color: #64748b;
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
            color: #64748b;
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

        .badge-gray {
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
            color: #334155;
        }

        .empty-box {
            padding: 18px;
            border-radius: 16px;
            color: #64748b;
            border: 1px dashed #cbd5e1;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        }

        /* MODAL */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.28);
            backdrop-filter: blur(6px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 999;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-box {
            width: 100%;
            max-width: 760px;
            max-height: 92vh;
            overflow-y: auto;
            background: rgba(255,255,255,0.96);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.7);
            border-radius: 24px;
            box-shadow: 0 22px 70px rgba(15, 23, 42, 0.20);
            animation: modalIn .22s ease;
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: translateY(12px) scale(.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-head {
            padding: 22px 22px 14px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
        }

        .modal-head h3 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
        }

        .modal-head p {
            margin: 6px 0 0;
            color: #64748b;
            font-size: 14px;
        }

        .modal-close {
            border: none;
            background: #eef2ff;
            color: #334155;
            width: 38px;
            height: 38px;
            border-radius: 999px;
            cursor: pointer;
            font-size: 20px;
            font-weight: 700;
        }

        .modal-body {
            padding: 0 22px 22px;
        }

        .error-box {
            background: linear-gradient(135deg, #fee2e2 0%, #ffe4e6 100%);
            color: #991b1b;
            padding: 12px 14px;
            border-radius: 12px;
            margin-bottom: 16px;
        }

        .error-box ul {
            margin: 0;
            padding-left: 18px;
        }

        .form-grid {
            display: grid;
            gap: 14px;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            font-size: 14px;
        }

        .field input,
        .field select,
        .field textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d6deea;
            border-radius: 14px;
            font-size: 14px;
            background: #fff;
            outline: none;
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: #93c5fd;
            box-shadow: 0 0 0 4px rgba(37,99,235,.08);
        }

        .field textarea {
            min-height: 110px;
            resize: vertical;
        }

        .help {
            font-size: 13px;
            color: #64748b;
            margin-top: 6px;
        }

        .weekdays {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 14px;
            margin-top: 4px;
        }

        .weekdays label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            color: #334155;
        }

        .weekdays input {
            width: auto;
            margin: 0;
        }

        .section-hidden {
            display: none;
        }

        .modal-actions {
            margin-top: 16px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-secondary {
            border: none;
            cursor: pointer;
            padding: 11px 16px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            color: #334155;
            background: #e2e8f0;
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

            .modal-head,
            .modal-body {
                padding-left: 16px;
                padding-right: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <div class="brand">
                <h1>Jadwal</h1>
                <p>Atur waktu pemberian pakan untuk setiap perangkat.</p>
            </div>

            <div class="navbar">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('monitoring') }}">Monitoring</a>
                <a href="{{ route('devices.index') }}">Perangkat</a>
                <a href="{{ route('schedules.index') }}" class="active">Jadwal</a>
                <a href="{{ route('feed-commands.index') }}">Perintah</a>
                <a href="{{ route('feed-logs.index') }}">Riwayat</a>
            </div>
        </div>

        <div class="hero">
            <h2>Atur jadwal pakan</h2>
            <p>
                Semua jadwal yang sudah dibuat ditampilkan di halaman ini.
                Anda bisa melihat perangkat tujuan, waktu pakan, hari aktif,
                dan status jadwal secara ringkas.
            </p>
        </div>

        <div class="card">
            <div class="header">
                <div>
                    <h3>Daftar jadwal</h3>
                    <p>Kelola jadwal yang sudah tersimpan dan tambahkan jadwal baru bila diperlukan.</p>
                </div>

                <button type="button" class="btn" id="openScheduleModal">+ Tambah jadwal</button>
            </div>

            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @php
                $dayMap = [
                    1 => 'Senin',
                    2 => 'Selasa',
                    3 => 'Rabu',
                    4 => 'Kamis',
                    5 => 'Jumat',
                    6 => 'Sabtu',
                    7 => 'Minggu',
                ];
            @endphp

            @if($schedules->count())
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Perangkat</th>
                                <th>Nama jadwal</th>
                                <th>Tipe</th>
                                <th>Mode</th>
                                <th>Periode</th>
                                <th>Jam pakan</th>
                                <th>Hari aktif</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($schedules as $index => $schedule)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="main-text">{{ $schedule->device->name ?? '-' }}</td>
                                    <td>
                                        <div class="main-text">{{ $schedule->name }}</div>
                                        <div class="sub-text">{{ $schedule->timezone }}</div>
                                    </td>
                                    <td><span class="badge badge-blue">{{ $schedule->schedule_type }}</span></td>
                                    <td><span class="badge badge-gray">{{ $schedule->repeat_mode }}</span></td>
                                    <td class="sub-text">
                                        Mulai: {{ $schedule->start_date }}<br>
                                        Selesai: {{ $schedule->end_date ?? '-' }}
                                    </td>
                                    <td>
                                        @foreach($schedule->times as $time)
                                            <span class="badge badge-blue">
                                                {{ \Carbon\Carbon::parse($time->feed_time)->format('H:i') }}
                                            </span>
                                        @endforeach
                                    </td>
                                    <td>
                                        @if($schedule->days->count())
                                            @foreach($schedule->days as $day)
                                                <span class="badge badge-yellow">
                                                    {{ $dayMap[$day->weekday] ?? $day->weekday }}
                                                </span>
                                            @endforeach
                                        @else
                                            <span class="sub-text">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $schedule->is_active ? 'badge-green' : 'badge-gray' }}">
                                            {{ $schedule->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-box">Belum ada jadwal pakan yang tersimpan.</div>
            @endif
        </div>
    </div>

    <div class="modal-overlay {{ $errors->any() ? 'show' : '' }}" id="scheduleModal">
        <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="scheduleModalTitle">
            <div class="modal-head">
                <div>
                    <h3 id="scheduleModalTitle">Tambah jadwal</h3>
                    <p>Isi data jadwal pakan yang akan ditambahkan.</p>
                </div>
                <button type="button" class="modal-close" id="closeScheduleModal">&times;</button>
            </div>

            <div class="modal-body">
                @if($errors->any())
                    <div class="error-box">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('schedules.store') }}" method="POST">
                    @csrf

                    <div class="form-grid">
                        <div class="field">
                            <label for="device_id">Perangkat</label>
                            <select name="device_id" id="device_id" required>
                                <option value="">-- Pilih perangkat --</option>
                                @foreach($devices as $device)
                                    <option value="{{ $device->id }}" @selected(old('device_id') == $device->id)>
                                        {{ $device->name }} ({{ $device->device_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label for="name">Nama jadwal</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Contoh: Pakan Pagi Kolam 1" required>
                        </div>

                        <div class="field">
                            <label for="schedule_type">Tipe jadwal</label>
                            <select name="schedule_type" id="schedule_type" required>
                                <option value="one_time" @selected(old('schedule_type') == 'one_time')>Sekali</option>
                                <option value="daily" @selected(old('schedule_type') == 'daily')>Harian</option>
                                <option value="weekly" @selected(old('schedule_type') == 'weekly')>Hari tertentu</option>
                            </select>
                        </div>

                        <div class="field">
                            <label for="repeat_mode">Mode ulang</label>
                            <select name="repeat_mode" id="repeat_mode" required>
                                <option value="once" @selected(old('repeat_mode', 'once') == 'once')>Sekali saja</option>
                                <option value="until_date" @selected(old('repeat_mode') == 'until_date')>Sampai tanggal tertentu</option>
                                <option value="forever" @selected(old('repeat_mode') == 'forever')>Selamanya</option>
                            </select>
                        </div>

                        <div class="field">
                            <label for="start_date">Tanggal mulai</label>
                            <input type="date" name="start_date" id="start_date" value="{{ old('start_date', now()->format('Y-m-d')) }}" required>
                        </div>

                        <div class="field" id="end-date-wrapper">
                            <label for="end_date">Tanggal selesai</label>
                            <input type="date" name="end_date" id="end_date" value="{{ old('end_date') }}">
                        </div>

                        <div class="field">
                            <label for="timezone">Timezone</label>
                            <select name="timezone" id="timezone" required>
                                <option value="Asia/Jakarta" @selected(old('timezone', 'Asia/Jakarta') === 'Asia/Jakarta')>Asia/Jakarta (WIB)</option>
                                <option value="Asia/Makassar" @selected(old('timezone') === 'Asia/Makassar')>Asia/Makassar (WITA)</option>
                                <option value="Asia/Jayapura" @selected(old('timezone') === 'Asia/Jayapura')>Asia/Jayapura (WIT)</option>
                            </select>
                            <div class="help">Pilih timezone yang sesuai agar jadwal diproses dengan tepat.</div>
                        </div>

                        <div class="field">
                            <label for="times_text">Jam pakan</label>
                            <textarea
                                name="times_text"
                                id="times_text"
                                placeholder="Masukkan satu jam per baris&#10;Contoh:&#10;08:00&#10;13:00&#10;18:00"
                                required
                            >{{ old('times_text') }}</textarea>
                            <div class="help">Format jam harus HH:MM. Satu jadwal bisa memiliki beberapa jam.</div>
                        </div>

                        <div class="field" id="weekdays-wrapper">
                            <label>Hari aktif</label>
                            <div class="weekdays">
                                <label><input type="checkbox" name="weekdays[]" value="1" {{ in_array('1', old('weekdays', [])) ? 'checked' : '' }}> Senin</label>
                                <label><input type="checkbox" name="weekdays[]" value="2" {{ in_array('2', old('weekdays', [])) ? 'checked' : '' }}> Selasa</label>
                                <label><input type="checkbox" name="weekdays[]" value="3" {{ in_array('3', old('weekdays', [])) ? 'checked' : '' }}> Rabu</label>
                                <label><input type="checkbox" name="weekdays[]" value="4" {{ in_array('4', old('weekdays', [])) ? 'checked' : '' }}> Kamis</label>
                                <label><input type="checkbox" name="weekdays[]" value="5" {{ in_array('5', old('weekdays', [])) ? 'checked' : '' }}> Jumat</label>
                                <label><input type="checkbox" name="weekdays[]" value="6" {{ in_array('6', old('weekdays', [])) ? 'checked' : '' }}> Sabtu</label>
                                <label><input type="checkbox" name="weekdays[]" value="7" {{ in_array('7', old('weekdays', [])) ? 'checked' : '' }}> Minggu</label>
                            </div>
                        </div>
                    </div>

                    <div class="modal-actions">
                        <button type="button" class="btn-secondary" id="cancelScheduleModal">Batal</button>
                        <button type="submit" class="btn">Simpan jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const scheduleModal = document.getElementById('scheduleModal');
        const openScheduleModal = document.getElementById('openScheduleModal');
        const closeScheduleModal = document.getElementById('closeScheduleModal');
        const cancelScheduleModal = document.getElementById('cancelScheduleModal');

        const scheduleTypeEl = document.getElementById('schedule_type');
        const repeatModeEl = document.getElementById('repeat_mode');
        const weekdaysWrapper = document.getElementById('weekdays-wrapper');
        const endDateWrapper = document.getElementById('end-date-wrapper');
        const endDateInput = document.getElementById('end_date');

        function showScheduleModal() {
            scheduleModal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function hideScheduleModal() {
            scheduleModal.classList.remove('show');
            document.body.style.overflow = '';
        }

        function toggleScheduleFormState() {
            const scheduleType = scheduleTypeEl.value;

            if (scheduleType === 'weekly') {
                weekdaysWrapper.classList.remove('section-hidden');
            } else {
                weekdaysWrapper.classList.add('section-hidden');
            }

            if (scheduleType === 'one_time') {
                repeatModeEl.value = 'once';
                repeatModeEl.style.backgroundColor = '#f3f4f6';
            } else {
                repeatModeEl.style.backgroundColor = '';
            }

            const effectiveRepeatMode = scheduleType === 'one_time'
                ? 'once'
                : repeatModeEl.value;

            if (effectiveRepeatMode === 'until_date') {
                endDateWrapper.classList.remove('section-hidden');
                endDateInput.removeAttribute('disabled');
            } else {
                endDateWrapper.classList.add('section-hidden');
                endDateInput.setAttribute('disabled', 'disabled');
                endDateInput.value = '';
            }
        }

        openScheduleModal.addEventListener('click', showScheduleModal);
        closeScheduleModal.addEventListener('click', hideScheduleModal);
        cancelScheduleModal.addEventListener('click', hideScheduleModal);

        scheduleModal.addEventListener('click', function(e) {
            if (e.target === scheduleModal) {
                hideScheduleModal();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && scheduleModal.classList.contains('show')) {
                hideScheduleModal();
            }
        });

        scheduleTypeEl.addEventListener('change', toggleScheduleFormState);
        repeatModeEl.addEventListener('change', toggleScheduleFormState);

        toggleScheduleFormState();

        @if($errors->any())
            document.body.style.overflow = 'hidden';
        @endif
    </script>
</body>
</html>