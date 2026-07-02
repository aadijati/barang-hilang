<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangSelesai extends Model
{
    protected $table = 'barang_selesai';

    // Tabel barang_selesai hanya punya created_at, tidak ada updated_at
    const UPDATED_AT = null;

    protected $fillable = [
        'laporan_id',
        'admin_id',
        'nama_pengambil',
        'nim_pengambil',      // nullable — NonMahasiswa tidak punya NIM
        'tanggal_pengambilan',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_pengambilan' => 'date',
    ];

    // Relasi: barang selesai milik satu laporan
    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }

    // Relasi: barang selesai dikelola oleh satu admin
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}