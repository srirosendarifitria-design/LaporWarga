<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Pengaduan;
use App\Models\User;
use App\Models\RiwayatStatus;
use Carbon\Carbon;

class AdminPengaduanController extends Controller
{
    // ======================================
    // DASHBOARD ADMIN
    // ======================================

    public function index(Request $request)
    {
        $admin = User::findOrFail(session('admin_id'));

        // Pencarian dan filter
        $query = Pengaduan::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('judul', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengaduans = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // Statistik utama
        $total = Pengaduan::count();

        $menunggu = Pengaduan::where('status', 'Menunggu')->count();

        $diproses = Pengaduan::where('status', 'Diproses')->count();

        $selesai = Pengaduan::where('status', 'Selesai')->count();

        // Pengaduan hari ini
        $pengaduanBaru = Pengaduan::whereDate(
            'created_at',
            Carbon::today()
        )->count();

        $harian = $pengaduanBaru;

        // Pengaduan minggu ini
        $mingguan = Pengaduan::whereBetween('created_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])->count();

        // Pengaduan bulan ini
        $bulanan = Pengaduan::whereMonth(
            'created_at',
            Carbon::now()->month
        )->whereYear(
            'created_at',
            Carbon::now()->year
        )->count();

        return view('admin.dashboard', compact(
            'admin',
            'pengaduans',
            'total',
            'menunggu',
            'diproses',
            'selesai',
            'pengaduanBaru',
            'harian',
            'mingguan',
            'bulanan'
        ));
    }

    // ======================================
    // DETAIL PENGADUAN
    // ======================================

    public function show($id)
    {
        $pengaduan = Pengaduan::with('riwayatStatus')
            ->findOrFail($id);

        return view('admin.detail', compact('pengaduan'));
    }

    // ======================================
    // UPDATE STATUS PENGADUAN
    // ======================================

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Selesai',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);

        $statusLama = $pengaduan->status;
        $statusBaru = $request->status;

        if ($statusLama !== $statusBaru) {

            $pengaduan->update([
                'status' => $statusBaru
            ]);

            RiwayatStatus::create([
                'pengaduan_id' => $pengaduan->id,
                'status_sebelumnya' => $statusLama,
                'status_baru' => $statusBaru,
            ]);
        }

        return redirect('/admin')->with(
            'success',
            'Status pengaduan berhasil diperbarui!'
        );
    }

    // ======================================
    // EXPORT DATA PENGADUAN
    // ======================================

    public function export()
    {
        $pengaduans = Pengaduan::latest()->get();

        $filename = 'laporan-pengaduan-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($pengaduans) {

            $file = fopen('php://output', 'w');

            // Agar karakter Excel terbaca dengan benar
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'No',
                'Nama Pelapor',
                'Nomor HP',
                'Kategori',
                'Judul Pengaduan',
                'Isi Pengaduan',
                'Status',
                'Tanggal Pengaduan'
            ], ';');

            foreach ($pengaduans as $index => $pengaduan) {

                fputcsv($file, [
                    $index + 1,
                    $pengaduan->nama,
                    $pengaduan->nomor_hp,
                    $pengaduan->kategori,
                    $pengaduan->judul,
                    $pengaduan->isi,
                    $pengaduan->status,
                    $pengaduan->created_at
                ], ';');
            }

            fclose($file);

        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // ======================================
    // HAPUS PENGADUAN
    // ======================================

    public function destroy($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        // Hapus foto jika tersedia
        if ($pengaduan->foto) {
            Storage::disk('public')->delete($pengaduan->foto);
        }

        // Hapus riwayat status terlebih dahulu
        RiwayatStatus::where('pengaduan_id', $pengaduan->id)->delete();

        // Hapus pengaduan
        $pengaduan->delete();

        return redirect('/admin')->with(
            'success',
            'Pengaduan berhasil dihapus!'
        );
    }
}