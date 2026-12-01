<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan - LaporWarga</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f0fdf4;
            color: #1e293b;
            padding: 25px;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        header {
            background: linear-gradient(135deg, #087f5b, #16a085);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px #087f5b22;
        }

        header h2 {
            font-size: 25px;
            margin-bottom: 7px;
        }

        header p {
            opacity: 0.9;
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px #0000000d;
        }

        .section-title {
            color: #087f5b;
            font-size: 19px;
            margin-bottom: 22px;
        }

        .item {
            margin-bottom: 22px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e5e7eb;
        }

        .item strong {
            display: block;
            color: #087f5b;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .item p {
            line-height: 1.7;
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        .foto-bukti {
            display: block;
            max-width: 100%;
            width: 350px;
            max-height: 350px;
            object-fit: contain;
            border-radius: 12px;
            border: 1px solid #d1fae5;
            margin-top: 10px;
            cursor: zoom-in;
            transition: 0.2s;
        }

        .foto-bukti:hover {
            transform: scale(1.02);
        }

        .petunjuk-foto {
            color: #64748b;
            font-size: 12px;
            margin-top: 8px;
        }

        /* Tampilan foto besar */
        .modal-foto {
            display: none;
            position: fixed;
            z-index: 9999;
            inset: 0;
            background: rgba(0, 0, 0, 0.9);
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .modal-foto img {
            max-width: 95%;
            max-height: 90vh;
            object-fit: contain;
            border-radius: 10px;
        }

        .tutup-foto {
            position: absolute;
            top: 15px;
            right: 25px;
            color: white;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            background: transparent;
            border: none;
            width: auto;
            padding: 0 10px;
        }

        .tutup-foto:hover {
            background: transparent;
            color: #f87171;
        }

        .status {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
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

        hr {
            border: none;
            border-top: 1px solid #e5e7eb;
            margin: 25px 0;
        }

        .form-title {
            color: #087f5b;
            font-size: 19px;
            margin-bottom: 15px;
        }

        select {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            background: white;
            margin-bottom: 15px;
            outline: none;
        }

        select:focus {
            border-color: #16a085;
        }

        button.simpan {
            width: 100%;
            padding: 13px;
            background: #087f5b;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        button.simpan:hover {
            background: #066b4d;
        }

        .back {
            display: inline-block;
            margin-top: 22px;
            color: #087f5b;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .back:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .card {
                padding: 20px;
            }

            header {
                padding: 20px;
            }

            header h2 {
                font-size: 22px;
            }

            .modal-foto {
                padding: 10px;
            }

            .modal-foto img {
                max-width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <header>
        <h2>LaporWarga</h2>
        <p>Detail Pengaduan Warga</p>
    </header>

    <div class="card">

        <h3 class="section-title">Informasi Pengaduan</h3>

        <div class="item">
            <strong>Nama Pelapor</strong>
            <p>{{ $pengaduan->nama }}</p>
        </div>

        <div class="item">
            <strong>Nomor HP</strong>
            <p>{{ $pengaduan->nomor_hp }}</p>
        </div>

        <div class="item">
            <strong>Kategori</strong>
            <p>{{ $pengaduan->kategori }}</p>
        </div>

        <div class="item">
            <strong>Judul Pengaduan</strong>
            <p>{{ $pengaduan->judul }}</p>
        </div>

        <div class="item">
            <strong>Isi Pengaduan</strong>
            <p>{{ $pengaduan->isi }}</p>
        </div>

        <div class="item">
            <strong>Foto Bukti</strong>

            @if($pengaduan->foto)
                <img
                    src="{{ asset('storage/' . $pengaduan->foto) }}"
                    alt="Foto bukti pengaduan"
                    class="foto-bukti"
                    onclick="bukaFoto(this.src)">

                <p class="petunjuk-foto">
                    Klik foto untuk melihat ukuran lebih besar.
                </p>
            @else
                <p>Tidak ada foto bukti.</p>
            @endif
        </div>

        <div class="item">
            <strong>Status Pengaduan Saat Ini</strong>

            <span class="status {{ strtolower($pengaduan->status) }}">
                {{ $pengaduan->status }}
            </span>
        </div>

        <hr>

<h3 class="form-title">Riwayat Perubahan Status</h3>

@if($pengaduan->riwayatStatus->count() > 0)

    <div class="riwayat-list">

        @foreach($pengaduan->riwayatStatus as $riwayat)

            <div class="item">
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

@else

    <p style="color: #64748b; margin-bottom: 20px;">
        Belum ada perubahan status. Riwayat akan muncul setelah admin
        mengubah status pengaduan.
    </p>

@endif

<hr>

<h3 class="form-title">Ubah Status Pengaduan</h3>

        <form action="{{ route('admin.pengaduan.update', $pengaduan->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <select name="status" required>
                <option value="Menunggu"
                    {{ $pengaduan->status == 'Menunggu' ? 'selected' : '' }}>
                    Menunggu
                </option>

                <option value="Diproses"
                    {{ $pengaduan->status == 'Diproses' ? 'selected' : '' }}>
                    Diproses
                </option>

                <option value="Selesai"
                    {{ $pengaduan->status == 'Selesai' ? 'selected' : '' }}>
                    Selesai
                </option>
            </select>

            <button type="submit" class="simpan">Simpan Status</button>

        </form>

        <a href="{{ route('admin.dashboard') }}" class="back">
            ← Kembali ke Dashboard
        </a>

    </div>

</div>

<!-- Modal Foto -->
<div class="modal-foto" id="modalFoto" onclick="tutupFoto()">

    <button type="button" class="tutup-foto"
            onclick="tutupFoto()">&times;</button>

    <img id="gambarBesar" src="" alt="Foto bukti ukuran besar"
         onclick="event.stopPropagation()">

</div>

<script>
    function bukaFoto(src) {
        document.getElementById('gambarBesar').src = src;
        document.getElementById('modalFoto').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function tutupFoto() {
        document.getElementById('modalFoto').style.display = 'none';
        document.getElementById('gambarBesar').src = '';
        document.body.style.overflow = 'auto';
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            tutupFoto();
        }
    });
</script>

</body>
</html>