<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengaduan - LaporWarga</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #1e293b;
        }

        /* HEADER */
        header {
            background: white;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #087f5b;
        }

        .logo span {
            color: #1e293b;
        }

        header a {
            color: #087f5b;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        header a:hover {
            color: #065f46;
        }

        /* CONTAINER */
        .container {
            max-width: 800px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .form-box {
            background: white;
            padding: 38px;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.06);
            border: 1px solid #edf2f7;
        }

        .form-label {
            display: inline-block;
            background: #dcfce7;
            color: #087f5b;
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        h1 {
            color: #087f5b;
            font-size: 30px;
            margin-bottom: 12px;
        }

        .description {
            color: #64748b;
            line-height: 1.7;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .divider {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin-bottom: 25px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
            font-size: 14px;
            color: #334155;
        }

        .required {
            color: #dc2626;
        }

        input, select, textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            color: #1e293b;
            background: white;
            outline: none;
            transition: 0.3s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #087f5b;
            box-shadow: 0 0 0 3px rgba(8,127,91,0.10);
        }

        input[type="file"] {
            background: #f8fafc;
            cursor: pointer;
        }

        textarea {
            height: 140px;
            resize: vertical;
            line-height: 1.6;
        }

        .field-info {
            color: #94a3b8;
            font-size: 12px;
            margin-top: 7px;
        }

        /* NOTIFIKASI */
        .success {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 22px;
            border-left: 4px solid #16a34a;
            line-height: 1.6;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 22px;
            border-left: 4px solid #dc2626;
        }

        .error p {
            margin-bottom: 5px;
            font-size: 14px;
        }

        /* TOMBOL */
        button {
            width: 100%;
            padding: 15px;
            background: #087f5b;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #065f46;
            transform: translateY(-2px);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            color: #087f5b;
        }

        /* FOOTER */
        footer {
            background: #123b32;
            color: white;
            text-align: center;
            padding: 23px 15px;
            margin-top: 50px;
            font-size: 13px;
            line-height: 1.8;
        }

        /* RESPONSIVE */
        @media(max-width: 600px) {
            header {
                padding: 18px 5%;
            }

            .container {
                margin: 25px auto;
                padding: 0 14px;
            }

            .form-box {
                padding: 23px 18px;
            }

            h1 {
                font-size: 25px;
            }

            .description {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

<!-- HEADER -->
<header>
    <div class="logo">Lapor<span>Warga.</span></div>

    <a href="/">← Kembali ke Beranda</a>
</header>

<!-- FORM PENGADUAN -->
<div class="container">

    <div class="form-box">

        <div class="form-label">
            📝 LAYANAN PENGADUAN MASYARAKAT
        </div>

        <h1>Form Pengaduan</h1>

        <p class="description">
            Silakan isi formulir berikut dengan lengkap dan benar
            untuk menyampaikan keluhan, laporan, atau aspirasi Anda.
        </p>

        <hr class="divider">

        <!-- PESAN BERHASIL -->
        @if(session('success'))
            <div class="success">
                ✅ {{ session('success') }}
            </div>
        @endif

        <!-- PESAN KESALAHAN -->
        @if($errors->any())
            <div class="error">
                <strong>Terjadi kesalahan!</strong>

                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('pengaduan.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <!-- NAMA -->
            <div class="form-group">
                <label>
                    Nama Lengkap <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="nama"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('nama') }}"
                    required
                >
            </div>

            <!-- NOMOR HP -->
            <div class="form-group">
                <label>
                    Nomor HP <span class="required">*</span>
                </label>

                <input
                    type="tel"
                    name="nomor_hp"
                    placeholder="Contoh: 08xxxxxxxxxx"
                    value="{{ old('nomor_hp') }}"
                    required
                >

                <p class="field-info">
                    Gunakan nomor HP yang aktif untuk mengecek status pengaduan.
                </p>
            </div>

            <!-- KATEGORI -->
            <div class="form-group">
                <label>
                    Kategori Pengaduan <span class="required">*</span>
                </label>

                <select name="kategori" required>

                    <option value="">Pilih kategori pengaduan</option>

                    <option value="Infrastruktur"
                        {{ old('kategori') == 'Infrastruktur' ? 'selected' : '' }}>
                        Infrastruktur
                    </option>

                    <option value="Pelayanan Publik"
                        {{ old('kategori') == 'Pelayanan Publik' ? 'selected' : '' }}>
                        Pelayanan Publik
                    </option>

                    <option value="Lingkungan"
                        {{ old('kategori') == 'Lingkungan' ? 'selected' : '' }}>
                        Lingkungan
                    </option>

                    <option value="Keamanan"
                        {{ old('kategori') == 'Keamanan' ? 'selected' : '' }}>
                        Keamanan
                    </option>

                    <option value="Lainnya"
                        {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>
                        Lainnya
                    </option>

                </select>
            </div>

            <!-- JUDUL -->
            <div class="form-group">
                <label>
                    Judul Pengaduan <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="judul"
                    placeholder="Masukkan judul pengaduan"
                    value="{{ old('judul') }}"
                    required
                >
            </div>

            <!-- ISI -->
            <div class="form-group">
                <label>
                    Isi Pengaduan <span class="required">*</span>
                </label>

                <textarea
                    name="isi"
                    placeholder="Jelaskan pengaduan Anda secara lengkap..."
                    required
                >{{ old('isi') }}</textarea>

                <p class="field-info">
                    Jelaskan lokasi dan permasalahan yang ingin dilaporkan.
                </p>
            </div>

            <!-- FOTO -->
            <div class="form-group">
                <label>Foto Bukti</label>

                <input
                    type="file"
                    name="foto"
                    accept="image/*"
                >

                <p class="field-info">
                    Unggah foto sebagai bukti pendukung jika tersedia.
                </p>
            </div>

            <!-- TOMBOL -->
            <button type="submit">
                📩 Kirim Pengaduan
            </button>

        </form>

        <a href="/" class="back-link">
            Kembali ke halaman utama
        </a>

    </div>

</div>

<!-- FOOTER -->
<footer>
    <p><strong>LaporWarga.</strong></p>
    <p>Layanan Pengaduan Masyarakat</p>
    <p>© 2026 LaporWarga. Seluruh Hak Dilindungi.</p>
</footer>

</body>
</html>