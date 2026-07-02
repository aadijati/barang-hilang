<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';

    protected $fillable = [
        'user_id',              // diganti dari mahasiswa_id → user_id
        'admin_id',
        'kode_barang',
        'jenis_laporan',        // sekarang: 'Hilang' atau 'Ditemukan'
        'nama_barang',
        'tanggal_kejadian',     // diganti dari tanggal_ditemukan
        'lokasi_kejadian',      // diganti dari lokasi_ditemukan
        'no_hp',                // BARU — khusus laporan kehilangan
        'deskripsi',
        'status',               // 'Hilang','Ditemukan','Dicocokkan','Selesai'
    ];

    protected $casts = [
        'tanggal_kejadian' => 'date',   // disesuaikan nama kolom baru
    ];

    // Relasi: laporan milik satu user (pelapor)
    // diganti dari mahasiswa() → user()
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi: laporan diproses oleh satu admin
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    // Relasi: laporan punya banyak riwayat status
    public function riwayatStatus()
    {
        return $this->hasMany(RiwayatStatus::class, 'laporan_id');
    }

    // Relasi: laporan punya satu data barang selesai
    public function barangSelesai()
    {
        return $this->hasOne(BarangSelesai::class, 'laporan_id');
    }

    // Relasi: laporan hilang punya satu data pencocokan (BARU)
    public function pencocokanSebagaiHilang()
    {
        return $this->hasOne(Pencocokan::class, 'laporan_hilang_id');
    }

    // Relasi: laporan temuan punya satu data pencocokan (BARU)
    public function pencocokanSebagaiTemuan()
    {
        return $this->hasOne(Pencocokan::class, 'laporan_ditemukan_id');
    }
}