<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin - LaporWarga</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f3;
            color: #333;
        }

        header {
            background: #087f5b;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        header h2 {
            font-size: 22px;
        }

        .container {
            max-width: 750px;
            margin: 35px auto;
            padding: 0 18px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
            margin-bottom: 22px;
        }

        .profile-icon {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #d1fae5;
            color: #087f5b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin-bottom: 15px;
        }

        h3 {
            color: #087f5b;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #087f5b;
        }

        button, .back {
            display: inline-block;
            border: none;
            padding: 12px 18px;
            border-radius: 7px;
            background: #087f5b;
            color: white;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        button:hover, .back:hover {
            background: #066b4d;
        }

        .alert {
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
        }

        .logout {
            background: #dc3545;
        }

        .logout:hover {
            background: #b02a37;
        }

        .password-note {
            color: #777;
            font-size: 13px;
            margin-top: -8px;
            margin-bottom: 18px;
        }

        @media (max-width: 500px) {
            .card {
                padding: 20px;
            }

            header {
                padding: 16px;
            }
        }
    </style>
</head>
<body>

<header>
    <h2>👤 Profil Admin</h2>
    <span>LaporWarga</span>
</header>

<div class="container">

    <!-- EDIT PROFIL -->
    <div class="card">

        <div class="profile-icon">👤</div>

        <h3>Informasi Profil Admin</h3>

        @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Admin</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $admin->name) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label>Username</label>
                <input
                    type="text"
                    name="username"
                    value="{{ old('username', $admin->username) }}"
                    required
                >
            </div>

            <button type="submit">💾 Simpan Perubahan Profil</button>
        </form>
    </div>

    <!-- GANTI PASSWORD -->
    <div class="card">

        <h3>🔒 Ganti Password Admin</h3>

        @if(session('password_success'))
            <div class="alert success">
                {{ session('password_success') }}
            </div>
        @endif

        @if(session('password_error'))
            <div class="alert error">
                {{ session('password_error') }}
            </div>
        @endif

        <p class="password-note">
            Password baru harus memiliki minimal 8 karakter.
        </p>

        <form action="{{ route('admin.password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Password Lama</label>
                <input
                    type="password"
                    name="password_lama"
                    placeholder="Masukkan password lama"
                    required
                >
            </div>

            <div class="form-group">
                <label>Password Baru</label>
                <input
                    type="password"
                    name="password_baru"
                    placeholder="Masukkan password baru"
                    required
                >
            </div>

            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <input
                    type="password"
                    name="password_baru_confirmation"
                    placeholder="Ulangi password baru"
                    required
                >
            </div>

            <button type="submit">🔐 Perbarui Password</button>
        </form>

    </div>

    <!-- TOMBOL NAVIGASI -->
    <div class="actions">
        <a href="{{ route('admin.dashboard') }}" class="back">
            ← Kembali ke Dashboard
        </a>

        <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="logout">Logout</button>
        </form>
    </div>

</div>

</body>
</html>