<?php

namespace App\Http\Controllers;

use App\Models\BarangSelesai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BarangSelesaiController extends Controller
{
    // -------------------------------------------------------
    // HALAMAN BARANG SELESAI
    // -------------------------------------------------------
    public function index()
    {
        $barangSelesai = BarangSelesai::with(['laporan.user', 'admin'])
            ->latest()
            ->paginate(15);

        return view('admin.barang-selesai', compact('barangSelesai'));
    }

    // -------------------------------------------------------
    // EDIT BARANG SELESAI
    // -------------------------------------------------------
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pengambil'      => 'required|string|max:100',
            'nim_pengambil'       => 'nullable|string|max:20',   // nullable — NonMahasiswa
            'tanggal_pengambilan' => 'required|date',
            'keterangan'          => 'nullable|string',
            // Data laporan
            'jenis_laporan'       => 'required|in:Hilang,Ditemukan',
            'nama_barang'         => 'required|string|max:150',
            'tanggal_kejadian'    => 'required|date',             // diganti dari tanggal_ditemukan
            'lokasi_kejadian'     => 'required|string|max:200',  // diganti dari lokasi_ditemukan
            'no_hp'               => 'nullable|string|max:20',
            'deskripsi'           => 'nullable|string',
        ]);

        $item = BarangSelesai::findOrFail($id);

        DB::transaction(function () use ($request, $item) {
            // Update data barang selesai
            $item->update([
                'nama_pengambil'      => $request->nama_pengambil,
                'nim_pengambil'       => $request->nim_pengambil,
                'tanggal_pengambilan' => $request->tanggal_pengambilan,
                'keterangan'          => $request->keterangan,
            ]);

            // Update data laporan terkait
            $item->laporan->update([
                'jenis_laporan'    => $request->jenis_laporan,
                'nama_barang'      => $request->nama_barang,
                'tanggal_kejadian' => $request->tanggal_kejadian,
                'lokasi_kejadian'  => $request->lokasi_kejadian,
                'no_hp'            => $request->no_hp,
                'deskripsi'        => $request->deskripsi,
            ]);
        });

        return back()->with('success', 'Data barang selesai berhasil diperbarui.');
    }

    // -------------------------------------------------------
    // DELETE BARANG SELESAI
    // Hapus dari barang selesai, status laporan kembali ke Dicocokkan
    // -------------------------------------------------------
    public function destroy($id)
    {
        $item = BarangSelesai::findOrFail($id);
        $kode = $item->laporan->kode_barang;

        DB::transaction(function () use ($item) {
            // Kembalikan status laporan ke Dicocokkan
            $item->laporan->update(['status' => 'Dicocokkan']);
            $item->delete();
        });

        return back()->with('success', 'Laporan ' . $kode . ' berhasil dihapus dari barang selesai dan dikembalikan ke Dicocokkan.');
    }

    // -------------------------------------------------------
    // CETAK PDF SATU BARANG
    // -------------------------------------------------------
    public function cetak($id)
    {
        $item = BarangSelesai::with(['laporan.user', 'admin'])->findOrFail($id);
        return view('admin.cetak-pdf', compact('item'));
    }

    // -------------------------------------------------------
    // CETAK PDF SEMUA BARANG
    // -------------------------------------------------------
    public function cetakSemua()
    {
        $items = BarangSelesai::with(['laporan.user', 'admin'])
            ->latest()
            ->get();

        return view('admin.cetak-pdf-semua', compact('items'));
    }
}