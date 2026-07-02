<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pencocokan extends Model
{
    protected $table = 'pencocokan';

    // Tabel pencocokan hanya punya tanggal_cocok, tidak pakai created_at/updated_at Laravel
    public $timestamps = false;

    protected $fillable = [
        'laporan_hilang_id',
        'laporan_ditemukan_id',
        'admin_id',
        'tanggal_cocok',
    ];

    protected $casts = [
        'tanggal_cocok' => 'datetime',
    ];

    // Relasi: pencocokan merujuk ke laporan yang hilang
    public function laporanHilang()
    {
        return $this->belongsTo(Laporan::class, 'laporan_hilang_id');
    }

    // Relasi: pencocokan merujuk ke laporan yang ditemukan
    public function laporanDitemukan()
    {
        return $this->belongsTo(Laporan::class, 'laporan_ditemukan_id');
    }

    // Relasi: pencocokan dilakukan oleh satu admin
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}