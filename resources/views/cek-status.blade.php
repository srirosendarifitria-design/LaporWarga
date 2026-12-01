<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status - LaporWarga</title>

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
            min-height: 100vh;
        }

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

        .container {
            width: 100%;
            max-width: 700px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .form-box {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            border: 1px solid #edf2f7;
        }

        .label {
            display: inline-block;
            background: #dcfce7;
            color: #087f5b;
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        h2 {
            color: #087f5b;
            font-size: 28px;
            margin-bottom: 12px;
        }

        .deskripsi {
            color: #64748b;
            line-height: 1.7;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .hasil {
            margin-top: 25px;
            padding: 22px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .hasil h3 {
            color: #087f5b;
            margin-bottom: 18px;
            font-size: 19px;
        }

        .hasil p {
            color: #475569;
            margin: 12px 0;
            line-height: 1.6;
            font-size: 14px;
        }

        .status {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 13px;
            margin-top: 8px;
        }

        .menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .diproses {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .selesai {
            background: #dcfce7;
            color: #166534;
        }

        .notifikasi {
            margin-top: 18px;
            padding: 16px;
            border-radius: 9px;
            line-height: 1.7;
            font-size: 14px;
        }

        .notif-menunggu {
            background: #fffbeb;
            color: #92400e;
            border-left: 4px solid #f59e0b;
        }

        .notif-diproses {
            background: #eff6ff;
            color: #1e40af;
            border-left: 4px solid #3b82f6;
        }

        .notif-selesai {
            background: #f0fdf4;
            color: #166534;
            border-left: 4px solid #16a34a;
        }

        .riwayat-box {
            margin-top: 25px;
            padding: 20px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .riwayat-box h4 {
            color: #087f5b;
            font-size: 17px;
            margin-bottom: 22px;
        }

        .timeline {
            position: relative;
            padding-left: 28px;
        }

        .timeline::before {
            content: "";
            position: absolute;
            left: 7px;
            top: 5px;
            bottom: 10px;
            width: 2px;
            background: #bbf7d0;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 25px;
        }

        .timeline-item:last-child {
            margin-bottom: 0;
        }

        .timeline-dot {
            position: absolute;
            left: -28px;
            top: 3px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #16a085;
            border: 3px solid #d1fae5;
        }

        .timeline-item strong {
            display: block;
            color: #166534;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .timeline-item p {
            color: #64748b;
            font-size: 12px;
            margin: 0;
        }

        .timeline-item .keterangan {
            color: #475569;
            font-size: 13px;
            margin-top: 6px;
        }

        .kosong {
            margin-top: 22px;
            padding: 16px;
            background: #f1f5f9;
            color: #475569;
            border-radius: 9px;
            border-left: 4px solid #087f5b;
            font-size: 14px;
            line-height: 1.6;
        }

        .kembali {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #087f5b;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .kembali:hover {
            color: #065f46;
        }

        footer {
            background: #123b32;
            color: white;
            text-align: center;
            padding: 23px 15px;
            margin-top: 55px;
            font-size: 13px;
            line-height: 1.8;
        }

        @media(max-width: 600px) {
            header {
                padding: 18px 5%;
            }

            .container {
                margin: 25px auto;
                padding: 0 14px;
            }

            .form-box {
                padding: 24px 19px;
            }

            h2 {
                font-size: 24px;
            }

            .hasil {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">Lapor<span>Warga.</span></div>
    <a href="/">← Kembali ke Beranda</a>
</header>

<div class="container">
    <div class="form-box">

        <div class="label">
            🔍 LAYANAN PANTAU PENGADUAN
        </div>

        <h2>Cek Status Pengaduan</h2>

        <p class="deskripsi">
            Pantau perkembangan seluruh pengaduan yang telah
            kamu kirim melalui akun LaporWarga.
        </p>

        @forelse($pengaduans as $pengaduan)

            @php
                $status = strtolower($pengaduan->status);
                $riwayat = $pengaduan->riwayatStatus->sortBy('created_at');
            @endphp

            <div class="hasil">

                <h3>{{ $pengaduan->judul }}</h3>

                <p>
                    <strong>Nama:</strong>
                    {{ $pengaduan->nama }}
                </p>

                <p>
                    <strong>Kategori:</strong>
                    {{ $pengaduan->kategori }}
                </p>

                <p>
                    <strong>Tanggal Pengaduan:</strong>
                    {{ $pengaduan->created_at->translatedFormat('d F Y') }}
                </p>

                <p><strong>Status Pengaduan:</strong></p>

                <span class="status {{ $status }}">
                    {{ $pengaduan->status }}
                </span>

                @if($status == 'menunggu')

                    <div class="notifikasi notif-menunggu">
                        🔔 <strong>Laporan Diterima</strong><br>
                        Pengaduan kamu sudah berhasil diterima
                        dan sedang menunggu penanganan admin.
                    </div>

                @elseif($status == 'diproses')

                    <div class="notifikasi notif-diproses">
                        🔔 <strong>Laporan Sedang Diproses</strong><br>
                        Pengaduan kamu sedang ditangani oleh admin.
                        Mohon tunggu perkembangan selanjutnya.
                    </div>

                @elseif($status == 'selesai')

                    <div class="notifikasi notif-selesai">
                        ✅ <strong>Pengaduan Selesai</strong><br>
                        Pengaduan kamu sudah selesai ditangani.
                        Terima kasih telah menggunakan LaporWarga.
                    </div>

                @endif

                <div class="riwayat-box">

                    <h4>📋 Riwayat Perjalanan Pengaduan</h4>

                    <div class="timeline">

                        <div class="timeline-item">
                            <span class="timeline-dot"></span>

                            <strong>Pengaduan Diterima</strong>

                            <p>
                                {{ $pengaduan->created_at->translatedFormat('d F Y') }}
                                pukul
                                {{ $pengaduan->created_at->format('H:i') }}
                                WIB
                            </p>

                            <p class="keterangan">
                                Pengaduan berhasil dikirim dengan
                                status awal Menunggu.
                            </p>
                        </div>

                        @foreach($riwayat as $item)

                            <div class="timeline-item">
                                <span class="timeline-dot"></span>

                                <strong>
                                    {{ $item->status_sebelumnya }}
                                    →
                                    {{ $item->status_baru }}
                                </strong>

                                <p>
                                    {{ $item->created_at->translatedFormat('d F Y') }}
                                    pukul
                                    {{ $item->created_at->format('H:i') }}
                                    WIB
                                </p>

                                <p class="keterangan">
                                    Status pengaduan diperbarui menjadi
                                    {{ $item->status_baru }}.
                                </p>
                            </div>

                        @endforeach

                    </div>
                </div>

            </div>

        @empty

            <div class="kosong">
                📭 <strong>Belum Ada Pengaduan</strong><br>
                Kamu belum pernah mengirim pengaduan.
                Silakan buat pengaduan terlebih dahulu.
            </div>

        @endforelse

        <a href="/" class="kembali">
            ← Kembali ke Halaman Utama
        </a>

    </div>
</div>

<footer>
    <p><strong>LaporWarga.</strong></p>
    <p>Layanan Pengaduan Masyarakat</p>
    <p>© 2026 LaporWarga. Seluruh Hak Dilindungi.</p>
</footer>

</body>
</html>