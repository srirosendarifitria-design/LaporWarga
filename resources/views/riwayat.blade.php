<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengaduan - LaporWarga</title>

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
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .form-box {
            background: white;
            padding: 32px;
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

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #087f5b;
            box-shadow: 0 0 0 3px rgba(8,127,91,0.10);
        }

        button {
            width: 100%;
            padding: 14px;
            background: #087f5b;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #065f46;
        }

        .laporan {
            margin-top: 22px;
            padding: 22px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            break-inside: avoid;
        }

        .laporan h3 {
            color: #087f5b;
            font-size: 19px;
            margin-bottom: 16px;
        }

        .laporan p {
            color: #475569;
            margin: 12px 0;
            line-height: 1.6;
            font-size: 14px;
        }

        .foto-bukti {
            display: block;
            width: 100%;
            max-width: 300px;
            border-radius: 10px;
            margin-top: 10px;
            border: 1px solid #e2e8f0;
        }

        .status {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin-top: 5px;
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

        /* RIWAYAT STATUS */
        .riwayat-box {
            margin-top: 25px;
            padding: 18px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        .riwayat-box h4 {
            color: #087f5b;
            margin-bottom: 20px;
            font-size: 16px;
        }

        .timeline {
            border-left: 2px solid #bbf7d0;
            margin-left: 7px;
            padding-left: 20px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 22px;
        }

        .timeline-item:last-child {
            margin-bottom: 0;
        }

        .timeline-dot {
            position: absolute;
            left: -27px;
            top: 3px;
            width: 12px;
            height: 12px;
            background: #087f5b;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 0 0 2px #bbf7d0;
        }

        .timeline-item strong {
            color: #334155;
            font-size: 14px;
        }

        .timeline-item p {
            font-size: 12px;
            color: #64748b;
            margin-top: 6px;
        }

        .kosong {
            margin-top: 22px;
            padding: 17px;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 9px;
            border-left: 4px solid #dc2626;
            font-size: 14px;
            line-height: 1.6;
        }

        .tombol-cetak {
            margin-top: 22px;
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
            margin-top: 50px;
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
                padding: 23px 18px;
            }

            h2 {
                font-size: 24px;
            }

            .laporan {
                padding: 17px;
            }
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            header,
            .form-riwayat,
            .tombol-cetak,
            .kembali,
            footer {
                display: none !important;
            }

            .container {
                max-width: 100%;
                margin: 0;
                padding: 0;
            }

            .form-box {
                box-shadow: none;
                border: none;
                padding: 10px;
            }

            .laporan {
                background: white;
                break-inside: avoid;
            }

            .riwayat-box {
                break-inside: avoid;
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
            📋 LAYANAN RIWAYAT PENGADUAN
        </div>

        <h2>Riwayat Pengaduan</h2>

        <p class="deskripsi form-riwayat">
            Masukkan nomor HP yang digunakan saat mengirim pengaduan
            untuk melihat seluruh laporan yang pernah Anda kirimkan.
        </p>

        <form action="/riwayat" method="GET" class="form-riwayat">

            <input
                type="text"
                name="nomor_hp"
                placeholder="Masukkan nomor HP"
                value="{{ request('nomor_hp') }}"
                required
            >

            <button type="submit">
                📋 Lihat Riwayat
            </button>

        </form>

        @if(request()->filled('nomor_hp'))

            @forelse($pengaduans as $pengaduan)

                <div class="laporan">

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
                        <strong>Tanggal:</strong>
                        {{ $pengaduan->created_at->format('d-m-Y') }}
                    </p>

                    <p><strong>Foto Bukti:</strong></p>

                    @if($pengaduan->foto)
                        <img
                            src="{{ asset('storage/' . $pengaduan->foto) }}"
                            alt="Foto Bukti Pengaduan"
                            class="foto-bukti"
                        >
                    @else
                        <p>Tidak ada foto bukti.</p>
                    @endif

                    <p><strong>Status Pengaduan:</strong></p>

                    @php
                        $status = strtolower($pengaduan->status);
                    @endphp

                    <span class="status {{ $status }}">
                        {{ $pengaduan->status }}
                    </span>

                    <!-- TIMELINE RIWAYAT STATUS -->
                    <div class="riwayat-box">

                        <h4>📌 Perjalanan Status Pengaduan</h4>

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

                            </div>

                            @foreach($pengaduan->riwayatStatus->sortBy('created_at') as $riwayat)

                                <div class="timeline-item">

                                    <span class="timeline-dot"></span>

                                    <strong>
                                        {{ $riwayat->status_sebelumnya }}
                                        → 
                                        {{ $riwayat->status_baru }}
                                    </strong>

                                    <p>
                                        {{ $riwayat->created_at->translatedFormat('d F Y') }}
                                        pukul
                                        {{ $riwayat->created_at->format('H:i') }}
                                        WIB
                                    </p>

                                </div>

                            @endforeach

                        </div>

                    </div>

                </div>

            @empty

                <div class="kosong">
                    ❌ <strong>Riwayat Tidak Ditemukan</strong><br>
                    Belum ada pengaduan dengan nomor HP tersebut.
                    Silakan periksa kembali nomor HP Anda.
                </div>

            @endforelse

            @if($pengaduans->count() > 0)

                <button
                    type="button"
                    class="tombol-cetak"
                    onclick="window.print()"
                >
                    🖨️ Cetak / Simpan PDF
                </button>

            @endif

        @endif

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