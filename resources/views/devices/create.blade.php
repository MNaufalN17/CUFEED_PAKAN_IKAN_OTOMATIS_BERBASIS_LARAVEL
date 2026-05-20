<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Device</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            margin: 0;
            padding: 24px;
        }

        .container {
            max-width: 700px;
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

        input {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 8px;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="top-links">
            <a href="{{ route('devices.index') }}">← Kembali ke Devices</a>
        </div>

        <div class="card">
            <h1>Tambah Device</h1>

            @if($errors->any())
                <div class="error-box">
                    <ul style="margin:0; padding-left:18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('devices.store') }}" method="POST">
                @csrf

                <label for="name">Nama Device</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Contoh: ESP32 Kolam 2">

                <label for="device_code">Device Code</label>
                <input type="text" name="device_code" id="device_code" value="{{ old('device_code') }}" placeholder="Contoh: KOLAM-02">

                <label for="location">Lokasi</label>
                <input type="text" name="location" id="location" value="{{ old('location') }}" placeholder="Contoh: Kolam Belakang">

                <button type="submit" class="btn">Simpan Device</button>
            </form>
        </div>
    </div>
</body>
</html>