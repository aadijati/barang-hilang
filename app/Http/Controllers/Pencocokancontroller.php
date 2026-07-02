<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Pencocokan;
use App\Models\RiwayatStatus;
use App\Models\BarangSelesai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PencocokanController extends Controller
{
    // -------------------------------------------------------
    // HALAMAN PENCOCOKAN BARANG
    // Tampilkan daftar laporan hilang & laporan temuan
    // yang belum dicocokkan
    // -------------------------------------------------------
    public function index()
    {
        // Laporan kehilangan yang belum dicocokkan
        $laporanHilang = Laporan::with('user')
            ->where('jenis_laporan', 'Hilang')
            ->where('status', 'Hilang')
            ->latest()
            ->get();

        // Laporan penemuan yang belum dicocokkan
        $laporanDitemukan = Laporan::with('user')
            ->where('jenis_laporan', 'Ditemukan')
            ->where('status', 'Ditemukan')
            ->latest()
            ->get();

        // Barang yang sudah dicocokkan, menunggu diserahkan
        $barangDicocokkan = Pencocokan::with([
            'laporanHilang.user',
            'laporanDitemukan.user',
            'admin',
        ])->orderBy('tanggal_cocok', 'desc')->get();

        return view('admin.pencocokan', compact('laporanHilang', 'laporanDitemukan', 'barangDicocokkan'));
    }

    // -------------------------------------------------------
    // SERAHKAN BARANG ke pemilik
    // Ubah status kedua laporan menjadi Selesai
    // Otomatis buat entri di barang_selesai
    // -------------------------------------------------------
    public function serahkan($id)
    {
        $pencocokan = Pencocokan::with(['laporanHilang.user', 'laporanDitemukan'])->findOrFail($id);

        DB::transaction(function () use ($pencocokan) {
            $adminId = Auth::guard('admin')->id();

            // Update status kedua laporan jadi Selesai
            $pencocokan->laporanHilang->update(['status' => 'Selesai']);
            $pencocokan->laporanDitemukan->update(['status' => 'Selesai']);

            // Catat riwayat status
            RiwayatStatus::create([
                'laporan_id'  => $pencocokan->laporanHilang->id,
                'admin_id'    => $adminId,
                'status_lama' => 'Dicocokkan',
                'status_baru' => 'Selesai',
                'catatan'     => 'Barang diserahkan ke pemilik',
            ]);

            RiwayatStatus::create([
                'laporan_id'  => $pencocokan->laporanDitemukan->id,
                'admin_id'    => $adminId,
                'status_lama' => 'Dicocokkan',
                'status_baru' => 'Selesai',
                'catatan'     => 'Barang diserahkan ke pemilik',
            ]);

            // Buat entri barang selesai dari laporan hilang
            if (!$pencocokan->laporanHilang->barangSelesai) {
                BarangSelesai::create([
                    'laporan_id'          => $pencocokan->laporanHilang->id,
                    'admin_id'            => $adminId,
                    'nama_pengambil'      => $pencocokan->laporanHilang->user->nama,
                    'nim_pengambil'       => $pencocokan->laporanHilang->user->nim ?? null,
                    'tanggal_pengambilan' => now()->toDateString(),
                    'keterangan'          => 'Diserahkan setelah pencocokan dengan ' . $pencocokan->laporanDitemukan->kode_barang,
                ]);
            }

            // Hapus entri pencocokan agar tidak muncul lagi di tabel
            $pencocokan->delete();
        });

        return back()->with('success', 'Barang berhasil diserahkan ke pemilik dan status laporan diubah menjadi Selesai.');
    }

    // -------------------------------------------------------
    // AMBIL DETAIL LAPORAN (AJAX)
    // Dipanggil saat admin klik PILIH atau COCOKKAN
    // -------------------------------------------------------
    public function detail($id)
    {
        $laporan = Laporan::with('user')->findOrFail($id);

        return response()->json([
            'id'               => $laporan->id,
            'kode_barang'      => $laporan->kode_barang,
            'jenis_laporan'    => $laporan->jenis_laporan,
            'jenis_pengguna'   => $laporan->user->jenis_pengguna,
            'nama'             => $laporan->user->nama,
            'nim'              => $laporan->user->nim ?? '-',
            'nama_barang'      => $laporan->nama_barang,
            'lokasi_kejadian'  => $laporan->lokasi_kejadian,
            'tanggal_kejadian' => $laporan->tanggal_kejadian->format('d/m/Y'),
            'no_hp'            => $laporan->no_hp ?? '-',
            'deskripsi'        => $laporan->deskripsi ?? '-',
            'status'           => $laporan->status,
        ]);
    }

    // -------------------------------------------------------
    // SIMPAN PENCOCOKAN
    // Admin konfirmasi bahwa 2 laporan ini cocok
    // -------------------------------------------------------
    public function store(Request $request)
    {
        $request->validate([
            'laporan_hilang_id'    => 'required|exists:laporan,id',
            'laporan_ditemukan_id' => 'required|exists:laporan,id',
        ], [
            'laporan_hilang_id.required'    => 'Pilih laporan kehilangan terlebih dahulu.',
            'laporan_ditemukan_id.required' => 'Pilih laporan penemuan terlebih dahulu.',
        ]);

        $laporanHilang    = Laporan::findOrFail($request->laporan_hilang_id);
        $laporanDitemukan = Laporan::findOrFail($request->laporan_ditemukan_id);

        // Validasi: keduanya harus belum dicocokkan
        if ($laporanHilang->status !== 'Hilang') {
            return back()->with('error', 'Laporan kehilangan ini sudah dicocokkan sebelumnya.');
        }
        if ($laporanDitemukan->status !== 'Ditemukan') {
            return back()->with('error', 'Laporan penemuan ini sudah dicocokkan sebelumnya.');
        }

        DB::transaction(function () use ($laporanHilang, $laporanDitemukan) {
            $adminId = Auth::guard('admin')->id();

            // Simpan data pencocokan
            Pencocokan::create([
                'laporan_hilang_id'    => $laporanHilang->id,
                'laporan_ditemukan_id' => $laporanDitemukan->id,
                'admin_id'             => $adminId,
            ]);

            // Update status kedua laporan jadi Dicocokkan
            $laporanHilang->update(['status' => 'Dicocokkan']);
            $laporanDitemukan->update(['status' => 'Dicocokkan']);

            // Catat riwayat status laporan hilang
            RiwayatStatus::create([
                'laporan_id'  => $laporanHilang->id,
                'admin_id'    => $adminId,
                'status_lama' => 'Hilang',
                'status_baru' => 'Dicocokkan',
                'catatan'     => 'Dicocokkan dengan laporan temuan ' . $laporanDitemukan->kode_barang,
            ]);

            // Catat riwayat status laporan temuan
            RiwayatStatus::create([
                'laporan_id'  => $laporanDitemukan->id,
                'admin_id'    => $adminId,
                'status_lama' => 'Ditemukan',
                'status_baru' => 'Dicocokkan',
                'catatan'     => 'Dicocokkan dengan laporan hilang ' . $laporanHilang->kode_barang,
            ]);
        });

        return back()->with('success', 'Pencocokan berhasil! Status kedua laporan sudah diubah menjadi Dicocokkan.');
    }

    // -------------------------------------------------------
    // BATALKAN PENCOCOKAN
    // Admin membatalkan pencocokan yang sudah dilakukan
    // Kedua laporan kembali ke status semula
    // -------------------------------------------------------
    public function destroy($id)
    {
        $pencocokan = Pencocokan::with(['laporanHilang', 'laporanDitemukan'])->findOrFail($id);

        DB::transaction(function () use ($pencocokan) {
            $adminId = Auth::guard('admin')->id();

            // Kembalikan status kedua laporan
            $pencocokan->laporanHilang->update(['status' => 'Hilang']);
            $pencocokan->laporanDitemukan->update(['status' => 'Ditemukan']);

            // Catat riwayat pembatalan
            RiwayatStatus::create([
                'laporan_id'  => $pencocokan->laporanHilang->id,
                'admin_id'    => $adminId,
                'status_lama' => 'Dicocokkan',
                'status_baru' => 'Hilang',
                'catatan'     => 'Pencocokan dibatalkan oleh admin',
            ]);

            RiwayatStatus::create([
                'laporan_id'  => $pencocokan->laporanDitemukan->id,
                'admin_id'    => $adminId,
                'status_lama' => 'Dicocokkan',
                'status_baru' => 'Ditemukan',
                'catatan'     => 'Pencocokan dibatalkan oleh admin',
            ]);

            $pencocokan->delete();
        });

        return back()->with('success', 'Pencocokan berhasil dibatalkan. Kedua laporan dikembalikan ke status semula.');
    }

    // -------------------------------------------------------
    // SARAN PENCOCOKAN OTOMATIS (AJAX)
    // Sistem mencari laporan temuan yang nama barangnya mirip
    // dengan laporan hilang yang dipilih admin
    // -------------------------------------------------------
    public function saran($laporanHilangId)
    {
        $laporanHilang = Laporan::findOrFail($laporanHilangId);

        // Cari laporan temuan yang mirip berdasarkan nama barang
        $saran = Laporan::with('user')
            ->where('jenis_laporan', 'Ditemukan')
            ->where('status', 'Ditemukan')
            ->where(function ($q) use ($laporanHilang) {
                // Cocokkan nama barang (LIKE)
                $q->where('nama_barang', 'LIKE', '%' . $laporanHilang->nama_barang . '%')
                  ->orWhere('nama_barang', 'LIKE', '%' . explode(' ', $laporanHilang->nama_barang)[0] . '%');
            })
            ->get()
            ->map(function ($laporan) use ($laporanHilang) {
                // Hitung skor kecocokan
                $skor = 0;

                // Nama barang cocok (+3)
                similar_text(
                    strtolower($laporanHilang->nama_barang),
                    strtolower($laporan->nama_barang),
                    $persen
                );
                $skor += ($persen / 100) * 3;

                // Lokasi cocok (+2)
                similar_text(
                    strtolower($laporanHilang->lokasi_kejadian),
                    strtolower($laporan->lokasi_kejadian),
                    $persenLokasi
                );
                $skor += ($persenLokasi / 100) * 2;

                // Tanggal berdekatan (selisih ≤ 7 hari) (+1)
                $selisihHari = abs(
                    strtotime($laporanHilang->tanggal_kejadian) -
                    strtotime($laporan->tanggal_kejadian)
                ) / 86400;
                if ($selisihHari <= 7) $skor += 1;

                return [
                    'id'               => $laporan->id,
                    'kode_barang'      => $laporan->kode_barang,
                    'nama'             => $laporan->user->nama,
                    'nama_barang'      => $laporan->nama_barang,
                    'lokasi_kejadian'  => $laporan->lokasi_kejadian,
                    'tanggal_kejadian' => $laporan->tanggal_kejadian->format('d/m/Y'),
                    'skor'             => round($skor, 1),
                ];
            })
            ->sortByDesc('skor')
            ->values();

        return response()->json($saran);
    }
}