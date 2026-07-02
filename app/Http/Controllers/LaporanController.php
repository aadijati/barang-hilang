<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\User;
use App\Models\BarangSelesai;
use App\Models\RiwayatStatus;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    // -------------------------------------------------------
    // HALAMAN LAPORAN MASUK (admin)
    // Tampilkan semua laporan kecuali yang sudah Selesai
    // -------------------------------------------------------
    public function index()
    {
        $laporan = Laporan::with('user')
            ->whereIn('status', ['Hilang', 'Ditemukan',])
            ->latest()
            ->paginate(15);

        return view('admin.laporan-masuk', compact('laporan'));
    }

    // -------------------------------------------------------
    // FORM LAPORAN PELAPOR
    // Diakses dari device pelapor setelah login
    // -------------------------------------------------------
    public function create()
    {
        return view('pelapor.laporan-form');
    }

    // -------------------------------------------------------
    // SIMPAN LAPORAN PELAPOR
    // -------------------------------------------------------
    public function store(Request $request)
    {
        $rules = [
            'jenis_laporan'    => 'required|in:Hilang,Ditemukan',
            'nama_barang'      => 'required|string|max:150',
            'tanggal_kejadian' => 'required|date',
            'lokasi_kejadian'  => 'required|string|max:200',
            'deskripsi'        => 'nullable|string',
            'no_hp'            => 'nullable|string|max:20',
        ];


        // No HP wajib diisi jika laporan adalah Kehilangan
        if ($request->jenis_laporan === 'Hilang') {
            $rules['no_hp'] = 'required|string|max:20';
        }

        $request->validate($rules, [
            'jenis_laporan.required'    => 'Jenis laporan wajib dipilih.',
            'tanggal_kejadian.required' => 'Tanggal kejadian wajib diisi.',
            'lokasi_kejadian.required'  => 'Lokasi kejadian wajib diisi.',
            'nim.required'              => 'NIM wajib diisi untuk mahasiswa.',
            'no_hp.required'            => 'Nomor telepon wajib diisi untuk laporan kehilangan.',
        ]);

        DB::transaction(function () use ($request) {
            // Ambil user yang sedang login di guard 'user'
            $user = Auth::guard('user')->user();

            

            // Generate kode barang
            $prefix = $request->jenis_laporan === 'Hilang' ? 'HLG' : 'TMU';
            $tahun  = date('Y');
            $urut   = Laporan::where('jenis_laporan', $request->jenis_laporan)
                             ->whereYear('created_at', $tahun)
                             ->count() + 1;
            $kode   = $prefix . '-' . $tahun . '-' . str_pad($urut, 3, '0', STR_PAD_LEFT);

            Laporan::create([
                'user_id'          => $user->id,
                'admin_id'         => Admin::first()?->id,
                'kode_barang'      => $kode,
                'jenis_laporan'    => $request->jenis_laporan,
                'nama_barang'      => $request->nama_barang,
                'tanggal_kejadian' => $request->tanggal_kejadian,
                'lokasi_kejadian'  => $request->lokasi_kejadian,
                'no_hp'            => $request->jenis_laporan === 'Hilang' ? $request->no_hp : null,
                'deskripsi'        => $request->deskripsi,
                // Status awal otomatis sesuai jenis laporan
                'status'           => $request->jenis_laporan,
            ]);
        });

        return redirect()->route('pelapor.laporan.sukses');
    }

    // -------------------------------------------------------
    // HALAMAN SUKSES
    // -------------------------------------------------------
    public function sukses()
    {
        return view('pelapor.laporan-sukses');
    }

    // -------------------------------------------------------
    // EDIT LAPORAN (admin)
    // -------------------------------------------------------
    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis_laporan'    => 'required|in:Hilang,Ditemukan',
            'jenis_pengguna'   => 'required|in:Mahasiswa,Dosen,Staff,OB,Satpam',
            'nama'             => 'required|string|max:100',
            'nim'              => 'nullable|string|max:20',
            'nama_barang'      => 'required|string|max:150',
            'tanggal_kejadian' => 'required|date',
            'lokasi_kejadian'  => 'required|string|max:200',
            'no_hp'            => 'nullable|string|max:20',
            'deskripsi'        => 'nullable|string',
        ]);

        $laporan = Laporan::findOrFail($id);

        DB::transaction(function () use ($request, $laporan) {

    // Update data laporan saja
    $laporan->update([
        'jenis_laporan'    => $request->jenis_laporan,
        'nama_barang'      => $request->nama_barang,
        'tanggal_kejadian' => $request->tanggal_kejadian,
        'lokasi_kejadian'  => $request->lokasi_kejadian,
        'no_hp'            => $request->no_hp,
        'deskripsi'        => $request->deskripsi,
    ]);

});

        return back()->with('success', 'Laporan berhasil diperbarui.');
    }

    // -------------------------------------------------------
    // DELETE LAPORAN (admin)
    // -------------------------------------------------------
    public function destroy($id)
    {
        $laporan = Laporan::findOrFail($id);
        $kode    = $laporan->kode_barang;

        DB::transaction(function () use ($laporan) {
            $laporan->riwayatStatus()->delete();

            // Hapus pencocokan jika ada
            if ($laporan->pencocokanSebagaiHilang) {
                $laporan->pencocokanSebagaiHilang->delete();
            }
            if ($laporan->pencocokanSebagaiTemuan) {
                $laporan->pencocokanSebagaiTemuan->delete();
            }

            if ($laporan->barangSelesai) {
                $laporan->barangSelesai->delete();
            }

            $laporan->delete();
        });

        return back()->with('success', 'Laporan ' . $kode . ' berhasil dihapus.');
    }

    // -------------------------------------------------------
    // UPDATE STATUS LAPORAN (admin)
   // Status Selesai diberikan setelah barang yang telah dicocokkan
// berhasil diserahkan kepada pemilik.
    // Status Dicocokkan dikelola dari menu Pencocokan Barang
    // Status Selesai diubah dari menu Laporan Masuk oleh admin
    // -------------------------------------------------------
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Selesai',
        ]);

        $laporan    = Laporan::findOrFail($id);
        $statusLama = $laporan->status;
        $statusBaru = $request->status;

        if ($statusLama === $statusBaru) {
            return back();
        }

        DB::transaction(function () use ($laporan, $statusLama, $statusBaru) {
            $laporan->update(['status' => $statusBaru]);

            // Catat riwayat perubahan status
            RiwayatStatus::create([
                'laporan_id'  => $laporan->id,
                'admin_id'    => Auth::guard('admin')->id(),
                'status_lama' => $statusLama,
                'status_baru' => $statusBaru,
                'catatan'     => null,
            ]);

            // Jika status jadi Selesai → otomatis masuk ke barang selesai
            if ($statusBaru === 'Selesai' && !$laporan->barangSelesai) {
                BarangSelesai::create([
                    'laporan_id'          => $laporan->id,
                    'admin_id'            => Auth::guard('admin')->id(),
                    'nama_pengambil'      => $laporan->user->nama,
                    'nim_pengambil'       => $laporan->user->nim ?? null,
                    'tanggal_pengambilan' => now()->toDateString(),
                    'keterangan'          => null,
                ]);
            }
        });

        return back()->with('success', 'Status laporan berhasil diperbarui.');
    }
}