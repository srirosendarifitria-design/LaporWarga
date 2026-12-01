<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaporWarga - Pengaduan Masyarakat</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        html {
            scroll-behavior: smooth;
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
            position: sticky;
            top: 0;
            z-index: 100;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            color: #087f5b;
            font-size: 26px;
            font-weight: bold;
        }

        .logo span {
            color: #1e293b;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        nav a {
            text-decoration: none;
            color: #334155;
            font-weight: bold;
            font-size: 14px;
            transition: 0.3s;
        }

        nav a:hover {
            color: #087f5b;
        }

        /* AKUN PENGGUNA */
        .akun {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .akun-nama {
            color: #087f5b;
            font-weight: bold;
            font-size: 14px;
        }

        .akun a {
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            display: inline-block;
        }

        .btn-login {
            background: #087f5b;
            color: white !important;
            padding: 10px 17px;
            border-radius: 7px;
        }

        .btn-login:hover {
            background: #065f46;
        }

        .btn-daftar {
            border: 1px solid #087f5b;
            color: #087f5b !important;
            padding: 9px 16px;
            border-radius: 7px;
        }

        .btn-daftar:hover {
            background: #dcfce7;
        }

        .form-logout {
            margin: 0;
        }

        .btn-logout {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-logout:hover {
            background: #bb2d3b;
        }

        /* HERO */
        .hero {
            padding: 95px 8%;
            background: linear-gradient(120deg, #065f46, #087f5b, #16a085);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            max-width: 700px;
            position: relative;
            z-index: 2;
        }

        .hero-label {
            display: inline-block;
            background: rgba(255,255,255,0.16);
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: 45px;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 17px;
            line-height: 1.8;
            max-width: 570px;
            color: #e0f2e9;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 14px 24px;
            background: white;
            color: #087f5b;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: #dcfce7;
            transform: translateY(-2px);
        }

        .btn-status {
            display: inline-block;
            padding: 14px 24px;
            background: #064e3b;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-status:hover {
            background: #053b2d;
            transform: translateY(-2px);
        }

        .hero-decoration {
            position: absolute;
            width: 300px;
            height: 300px;
            border: 45px solid rgba(255,255,255,0.08);
            border-radius: 50%;
            right: 8%;
            top: 50px;
        }

        .hero-decoration::after {
            content: "";
            position: absolute;
            width: 120px;
            height: 120px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
            right: -100px;
            bottom: -100px;
        }

        /* INFORMASI */
        .info-section {
            padding: 35px 8%;
            background: white;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            text-align: center;
        }

        .info-item {
            padding: 15px;
        }

        .info-item h3 {
            color: #087f5b;
            font-size: 17px;
            margin-bottom: 8px;
        }

        .info-item p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        /* LAYANAN */
        .content {
            padding: 75px 8%;
            text-align: center;
        }

        .section-label {
            color: #087f5b;
            font-weight: bold;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .content h2 {
            font-size: 30px;
            margin-bottom: 12px;
            color: #1e293b;
        }

        .section-description {
            color: #64748b;
            line-height: 1.7;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            margin-top: 40px;
        }

        .card {
            background: white;
            padding: 32px 24px;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.05);
            transition: 0.3s;
            border: 1px solid #edf2f7;
        }

        .card:hover {
            transform: translateY(-7px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.09);
        }

        .card-icon {
            width: 65px;
            height: 65px;
            background: #dcfce7;
            color: #087f5b;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            font-size: 30px;
            margin: 0 auto 20px;
        }

        .card h3 {
            color: #087f5b;
            margin-bottom: 12px;
            font-size: 19px;
        }

        .card p {
            color: #64748b;
            line-height: 1.7;
            font-size: 14px;
            min-height: 48px;
        }

        .card a {
            display: inline-block;
            margin-top: 22px;
            padding: 11px 20px;
            background: #087f5b;
            color: white;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            transition: 0.3s;
        }

        .card a:hover {
            background: #065f46;
        }

        /* ALUR PENGADUAN */
        .alur-section {
            padding: 65px 8%;
            background: #eaf5f0;
            text-align: center;
        }

        .alur-section h2 {
            margin-bottom: 12px;
            font-size: 28px;
        }

        .alur-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 35px;
        }

        .alur-item {
            background: white;
            padding: 25px 20px;
            border-radius: 12px;
        }

        .nomor {
            width: 42px;
            height: 42px;
            background: #087f5b;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            margin: 0 auto 15px;
            font-weight: bold;
            font-size: 18px;
        }

        .alur-item h3 {
            color: #087f5b;
            margin-bottom: 10px;
        }

        .alur-item p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }

        /* FOOTER */
        footer {
            background: #123b32;
            color: white;
            text-align: center;
            padding: 28px 15px;
            line-height: 1.8;
        }

        footer p {
            font-size: 14px;
        }

        footer .footer-title {
            font-size: 19px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        /* RESPONSIVE */
        @media (max-width: 800px) {
            header {
                padding: 18px 5%;
            }

            nav {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero {
                padding: 75px 6%;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero-decoration {
                right: -120px;
                opacity: 0.5;
            }

            .content,
            .alur-section {
                padding: 60px 6%;
            }

            .cards {
                gap: 15px;
            }
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                gap: 16px;
            }

            nav {
                gap: 15px;
            }

            nav a {
                font-size: 13px;
            }

            .akun {
                justify-content: center;
                flex-wrap: wrap;
            }

            .logo {
                font-size: 24px;
            }

            .hero {
                padding: 65px 6%;
            }

            .hero h1 {
                font-size: 31px;
            }

            .hero p {
                font-size: 15px;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: flex-start;
            }

            .btn,
            .btn-status {
                width: 100%;
                text-align: center;
            }

            .info-section {
                grid-template-columns: 1fr;
                gap: 5px;
            }

            .cards,
            .alur-container {
                grid-template-columns: 1fr;
            }

            .content h2,
            .alur-section h2 {
                font-size: 25px;
            }

            .card p {
                min-height: auto;
            }
        }
    </style>
</head>

<body>

<!-- HEADER -->
<header>

    <div class="logo">Lapor<span>Warga.</span></div>

    <nav>
        <a href="/">Beranda</a>
        <a href="#layanan">Layanan</a>
        <a href="#alur">Alur Pengaduan</a>
        <a href="#tentang">Tentang</a>
    </nav>

    <!-- AKUN WARGA -->
    <div class="akun">

        @auth

            <span class="akun-nama">
                Halo, {{ Auth::user()->name }}
            </span>

            <form action="{{ route('warga.logout') }}"
                  method="POST"
                  class="form-logout">
                @csrf

                <button type="submit" class="btn-logout">
                    Logout
                </button>
            </form>

        @else

            <a href="{{ route('warga.login') }}" class="btn-login">
                Login
            </a>

            <a href="{{ route('warga.register') }}" class="btn-daftar">
                Daftar
            </a>

        @endauth

    </div>

</header>

<!-- HERO -->
<section class="hero">

    <div class="hero-decoration"></div>

    <div class="hero-content">

        <div class="hero-label">
            🌿 Layanan Pengaduan Masyarakat
        </div>

        <h1>Sampaikan Aspirasi Anda!</h1>

        <p>
            LaporWarga merupakan layanan pengaduan masyarakat
            untuk menyampaikan keluhan, aspirasi, dan laporan
            secara mudah dan transparan. Bersama kita wujudkan
            lingkungan yang lebih baik.
        </p>

        <div class="hero-buttons">

            <a href="/pengaduan" class="btn">
                📝 Buat Pengaduan
            </a>

            <a href="/cek-status" class="btn-status">
                🔍 Cek Status
            </a>

        </div>

    </div>

</section>

<!-- INFORMASI -->
<section class="info-section">

    <div class="info-item">
        <h3>📱 Mudah Digunakan</h3>
        <p>
            Sampaikan pengaduan dengan mudah melalui layanan online.
        </p>
    </div>

    <div class="info-item">
        <h3>📋 Transparan</h3>
        <p>
            Pantau perkembangan laporan yang telah disampaikan.
        </p>
    </div>

    <div class="info-item">
        <h3>🤝 Untuk Masyarakat</h3>
        <p>
            Menjadi sarana penyampaian aspirasi dan keluhan masyarakat.
        </p>
    </div>

</section>

<!-- LAYANAN -->
<section class="content" id="layanan">

    <div class="section-label">Layanan LaporWarga</div>

    <h2>Layanan Kami</h2>

    <p class="section-description">
        Pilih layanan yang ingin Anda gunakan.
    </p>

    <div class="cards">

        <div class="card">

            <div class="card-icon">📝</div>

            <h3>Buat Pengaduan</h3>

            <p>
                Sampaikan laporan, keluhan, atau aspirasi
                Anda melalui formulir pengaduan.
            </p>

            <a href="/pengaduan">Mulai Melapor</a>

        </div>

        <div class="card">

            <div class="card-icon">📋</div>

            <h3>Riwayat Laporan</h3>

            <p>
                Lihat daftar dan perkembangan pengaduan
                yang telah Anda kirimkan.
            </p>

            <a href="/riwayat">Lihat Riwayat</a>

        </div>

        <div class="card">

            <div class="card-icon">🔍</div>

            <h3>Pantau Laporan</h3>

            <p>
                Periksa status pengaduan untuk mengetahui
                perkembangan penanganan laporan Anda.
            </p>

            <a href="/cek-status">Cek Sekarang</a>

        </div>

    </div>

</section>

<!-- ALUR PENGADUAN -->
<section class="alur-section" id="alur">

    <div class="section-label">Cara Menggunakan</div>

    <h2>Alur Pengaduan</h2>

    <p class="section-description">
        Ikuti langkah mudah berikut untuk menyampaikan pengaduan.
    </p>

    <div class="alur-container">

        <div class="alur-item">

            <div class="nomor">1</div>

            <h3>Kirim Pengaduan</h3>

            <p>
                Isi formulir pengaduan dengan data dan
                informasi laporan yang lengkap.
            </p>

        </div>

        <div class="alur-item">

            <div class="nomor">2</div>

            <h3>Proses Laporan</h3>

            <p>
                Admin akan memeriksa dan memperbarui
                status pengaduan yang masuk.
            </p>

        </div>

        <div class="alur-item">

            <div class="nomor">3</div>

            <h3>Pantau Status</h3>

            <p>
                Masyarakat dapat memeriksa perkembangan
                pengaduan melalui fitur cek status.
            </p>

        </div>

    </div>

</section>

<!-- FOOTER -->
<footer id="tentang">

    <p class="footer-title">LaporWarga.</p>

    <p>
        Layanan Pengaduan Masyarakat
    </p>

    <p>
        © 2026 LaporWarga. Seluruh Hak Dilindungi.
    </p>

</footer>

</body>
</html>