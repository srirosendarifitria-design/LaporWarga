<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - LaporWarga</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #1d4ed8;
            color: white;
            padding: 22px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h2 {
            margin-bottom: 5px;
        }

        .header-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .profil {
            background: white;
            color: #1d4ed8;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .logout {
            background: #dc2626;
            color: white;
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .rekap-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        .card h3 {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 12px;
        }

        .card p {
            font-size: 28px;
            font-weight: bold;
            color: #1d4ed8;
        }

        .rekap-cards .card p {
            color: #087f5b;
        }

        .notifikasi {
            background: #dbeafe;
            color: #1e40af;
            padding: 18px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 5px solid #2563eb;
        }

        .notifikasi p {
            margin-top: 8px;
            line-height: 1.5;
        }

        .grafik-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        .grafik-box h3 {
            margin-bottom: 20px;
            color: #1e3a8a;
        }

        .grafik-item {
            margin-bottom: 18px;
        }

        .grafik-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 7px;
            font-weight: bold;
        }

        .grafik-bar {
            height: 14px;
            background: #e5e7eb;
            border-radius: 20px;
            overflow: hidden;
        }

        .grafik-isi {
            height: 100%;
            border-radius: 20px;
        }

        .bar-menunggu {
            background: #f59e0b;
        }

        .bar-diproses {
            background: #3b82f6;
        }

        .bar-selesai {
            background: #16a34a;
        }

        .table-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            overflow-x: auto;
        }

        .table-box h3 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .status-diproses {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-selesai {
            background: #dcfce7;
            color: #166534;
        }

        .detail {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .hapus {
            background: #dc2626;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .cetak {
            padding: 12px 18px;
            background: #087f5b;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .download-excel {
            display: inline-block;
            padding: 12px 18px;
            background: #16a34a;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 20px;
            margin-right: 8px;
        }

        .download-excel:hover {
            background: #15803d;
        }

        @media (max-width: 700px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .rekap-cards {
                grid-template-columns: 1fr;
            }

            header {
                padding: 20px;
            }
        }

        @media print {
            body {
                background: white;
            }

            header, .cards, .rekap-cards, .grafik-box,
            .pencarian, .aksi, .cetak, .download-excel,
            .success, .notifikasi {
                display: none !important;
            }

            .container {
                max-width: 100%;
                margin: 0;
                padding: 0;
            }

            .table-box {
                box-shadow: none;
                padding: 0;
            }

            table {
                min-width: 100%;
            }

            th, td {
                border: 1px solid #999;
            }

            th {
                background: #eee !important;
                color: black;
            }

            .status {
                background: white;
                color: black;
            }

            @page {
                size: landscape;
                margin: 15mm;
            }
        }
    </style>
</head>

<body>

<header>
    <div>
        <h2>Dashboard Admin</h2>

        <p>
            Selamat datang,
            <strong>{{ $admin->name }}</strong>!
        </p>

        <p>LaporWarga - Sistem Pengaduan Masyarakat</p>
    </div>

    <div class="header-buttons">
        <a href="/profil-admin" class="profil">Profil Admin</a>

        <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="logout">Logout</button>
        </form>
    </div>
</header>

<div class="container">

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Notifikasi Pengaduan Baru -->
    <div class="notifikasi">
        <strong>🔔 Notifikasi Pengaduan Baru</strong>

        <p>
            Ada <strong>{{ $pengaduanBaru }}</strong>
            pengaduan yang masuk hari ini.
        </p>

        <p>
            📅 Tanggal:
            <strong>{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</strong>
        </p>

        @if($pengaduanBaru > 0)
            <p style="margin-top:10px;">
                <strong>
                    Silakan periksa daftar pengaduan untuk menindaklanjuti laporan masyarakat.
                </strong>
            </p>
        @else
            <p style="margin-top:10px;">
                Belum ada pengaduan baru hari ini.
            </p>
        @endif
    </div>

    <!-- Statistik Utama -->
    <div class="cards">

        <div class="card">
            <h3>Total Pengaduan</h3>
            <p>{{ $total }}</p>
        </div>

        <div class="card">
            <h3>Menunggu</h3>
            <p>{{ $menunggu }}</p>
        </div>

        <div class="card">
            <h3>Diproses</h3>
            <p>{{ $diproses }}</p>
        </div>

        <div class="card">
            <h3>Selesai</h3>
            <p>{{ $selesai }}</p>
        </div>

    </div>

    <!-- Rekap Pengaduan -->
    <h3 style="margin-bottom:15px;">Rekap Pengaduan</h3>

    <div class="rekap-cards">

        <div class="card">
            <h3>Pengaduan Hari Ini</h3>
            <p>{{ $harian }}</p>
        </div>

        <div class="card">
            <h3>Pengaduan Minggu Ini</h3>
            <p>{{ $mingguan }}</p>
        </div>

        <div class="card">
            <h3>Pengaduan Bulan Ini</h3>
            <p>{{ $bulanan }}</p>
        </div>

    </div>

    <!-- Grafik Statistik Pengaduan -->
    <div class="grafik-box">

        <h3>Grafik Statistik Pengaduan</h3>

        @php
            $maksimal = max($total, 1);
        @endphp

        <div class="grafik-item">
            <div class="grafik-info">
                <span>Menunggu</span>
                <span>{{ $menunggu }}</span>
            </div>

            <div class="grafik-bar">
                <div class="grafik-isi bar-menunggu"
                     style="width: {{ ($menunggu / $maksimal) * 100 }}%">
                </div>
            </div>
        </div>

        <div class="grafik-item">
            <div class="grafik-info">
                <span>Diproses</span>
                <span>{{ $diproses }}</span>
            </div>

            <div class="grafik-bar">
                <div class="grafik-isi bar-diproses"
                     style="width: {{ ($diproses / $maksimal) * 100 }}%">
                </div>
            </div>
        </div>

        <div class="grafik-item">
            <div class="grafik-info">
                <span>Selesai</span>
                <span>{{ $selesai }}</span>
            </div>

            <div class="grafik-bar">
                <div class="grafik-isi bar-selesai"
                     style="width: {{ ($selesai / $maksimal) * 100 }}%">
                </div>
            </div>
        </div>

    </div>

    <!-- Daftar Pengaduan -->
    <div class="table-box">

        <h3>Daftar Pengaduan Masyarakat</h3>

        <form action="/admin" method="GET"
              class="pencarian"
              style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px;">

            <input
                type="text"
                name="search"
                placeholder="Cari nama, judul, atau kategori..."
                value="{{ request('search') }}"
                style="padding:12px; border:1px solid #cbd5e1; border-radius:8px; flex:1; min-width:200px;"
            >

            <select name="status"
                    style="padding:12px; border:1px solid #cbd5e1; border-radius:8px;">

                <option value="">Semua Status</option>

                <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>
                    Menunggu
                </option>

                <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>
                    Diproses
                </option>

                <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>
                    Selesai
                </option>

            </select>

            <button type="submit"
                    style="padding:12px 20px; background:#2563eb; color:white; border:none; border-radius:8px;">
                Cari
            </button>

            <a href="/admin"
               style="padding:12px; background:#e2e8f0; color:#1e293b; text-decoration:none; border-radius:8px;">
                Reset
            </a>

        </form>

        <!-- Tombol Download Excel -->
        <a href="{{ route('admin.export') }}" class="download-excel">
            📥 Download Excel
        </a>

        <!-- Tombol Cetak PDF -->
        <button type="button" class="cetak" onclick="window.print()">
            Cetak / Simpan PDF
        </button>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th class="aksi">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pengaduans as $pengaduan)

                    <tr>
                        <td>{{ $pengaduans->firstItem() + $loop->index }}</td>

                        <td>{{ $pengaduan->nama }}</td>

                        <td>{{ $pengaduan->kategori }}</td>

                        <td>{{ $pengaduan->judul }}</td>

                        <td>
                            <span class="status
                                @if($pengaduan->status == 'Menunggu')
                                    status-menunggu
                                @elseif($pengaduan->status == 'Diproses')
                                    status-diproses
                                @elseif($pengaduan->status == 'Selesai')
                                    status-selesai
                                @endif
                            ">
                                {{ $pengaduan->status }}
                            </span>
                        </td>

                        <td class="aksi">

                            <a class="detail"
                               href="{{ route('admin.pengaduan.show', $pengaduan->id) }}">
                                Detail
                            </a>

                            <form
                                action="{{ route('admin.pengaduan.destroy', $pengaduan->id) }}"
                                method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('Yakin ingin menghapus pengaduan ini? Data yang dihapus tidak dapat dikembalikan.')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="hapus">
                                    Hapus
                                </button>

                            </form>

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" style="text-align:center;">
                            Belum ada pengaduan.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

        <div style="margin-top:20px;">
            {{ $pengaduans->links() }}
        </div>

    </div>

</div>

</body>
</html>