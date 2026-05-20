<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jadwal Pakan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            margin: 0;
            padding: 24px;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .top-links {
            margin-bottom: 20px;
        }

        .top-links a {
            margin-right: 15px;
            text-decoration: none;
            color: #0b66c3;
            font-weight: bold;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }

        textarea {
            min-height: 120px;
        }

        .btn {
            background: #0b66c3;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .error-box {
            background: #ffeaea;
            color: #b42318;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        .weekdays {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 16px;
        }

        .weekdays label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: normal;
            margin: 0;
        }

        .weekdays input {
            width: auto;
            margin: 0;
        }

        .help {
            font-size: 13px;
            color: #666;
            margin-top: -10px;
            margin-bottom: 16px;
        }

        .section-hidden {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-links">
            <a href="{{ route('schedules.index') }}">← Kembali ke Jadwal</a>
        </div>

        <div class="card">
            <h1>Tambah Jadwal Pakan</h1>

            @if($errors->any())
                <div class="error-box">
                    <ul style="margin:0; padding-left:18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('schedules.store') }}" method="POST">
                @csrf

                <label for="device_id">Device</label>
                <select name="device_id" id="device_id" required>
                    <option value="">-- Pilih Device --</option>
                    @foreach($devices as $device)
                        <option value="{{ $device->id }}" @selected(old('device_id') == $device->id)>
                            {{ $device->name }} ({{ $device->device_code }})
                        </option>
                    @endforeach
                </select>

                <label for="name">Nama Jadwal</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Pakan Pagi Kolam 1"
                    required
                >

                <label for="schedule_type">Tipe Jadwal</label>
                <select name="schedule_type" id="schedule_type" required>
                    <option value="one_time" @selected(old('schedule_type') == 'one_time')>Sekali</option>
                    <option value="daily" @selected(old('schedule_type') == 'daily')>Harian</option>
                    <option value="weekly" @selected(old('schedule_type') == 'weekly')>Hari Tertentu</option>
                </select>

                <label for="repeat_mode">Mode Ulang</label>
                <select name="repeat_mode" id="repeat_mode" required>
                    <option value="once" @selected(old('repeat_mode', 'once') == 'once')>Sekali saja</option>
                    <option value="until_date" @selected(old('repeat_mode') == 'until_date')>Sampai tanggal tertentu</option>
                    <option value="forever" @selected(old('repeat_mode') == 'forever')>Selamanya</option>
                </select>

                <label for="start_date">Tanggal Mulai</label>
                <input
                    type="date"
                    name="start_date"
                    id="start_date"
                    value="{{ old('start_date', now()->format('Y-m-d')) }}"
                    required
                >

                <div id="end-date-wrapper">
                    <label for="end_date">Tanggal Selesai</label>
                    <input
                        type="date"
                        name="end_date"
                        id="end_date"
                        value="{{ old('end_date') }}"
                    >
                </div>

                <label for="timezone">Timezone</label>
                <select name="timezone" id="timezone" required>
                    <option value="Asia/Jakarta" @selected(old('timezone', 'Asia/Jakarta') === 'Asia/Jakarta')>Asia/Jakarta (WIB)</option>
                    <option value="Asia/Makassar" @selected(old('timezone') === 'Asia/Makassar')>Asia/Makassar (WITA)</option>
                    <option value="Asia/Jayapura" @selected(old('timezone') === 'Asia/Jayapura')>Asia/Jayapura (WIT)</option>
                </select>
                <div class="help">Pilih timezone yang valid agar jadwal bisa diproses scheduler.</div>

                <label for="times_text">Jam Pakan</label>
                <textarea
                    name="times_text"
                    id="times_text"
                    placeholder="Masukkan satu jam per baris&#10;Contoh:&#10;08:00&#10;13:00&#10;18:00"
                    required
                >{{ old('times_text') }}</textarea>
                <div class="help">
                    Format jam harus HH:MM. Satu jadwal bisa punya beberapa jam.
                    Untuk pengujian cepat, isi satu jam 2–3 menit ke depan.
                </div>

                <div id="weekdays-wrapper">
                    <label>Hari Aktif (khusus tipe Hari Tertentu)</label>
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

                <button type="submit" class="btn">Simpan Jadwal</button>
            </form>
        </div>
    </div>

    <script>
    const scheduleTypeEl = document.getElementById('schedule_type');
    const repeatModeEl = document.getElementById('repeat_mode');
    const weekdaysWrapper = document.getElementById('weekdays-wrapper');
    const endDateWrapper = document.getElementById('end-date-wrapper');
    const endDateInput = document.getElementById('end_date');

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

    scheduleTypeEl.addEventListener('change', toggleScheduleFormState);
    repeatModeEl.addEventListener('change', toggleScheduleFormState);

    toggleScheduleFormState();
</script>
</body>
</html>