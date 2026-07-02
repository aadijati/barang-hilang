<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatStatus extends Model
{
    protected $table = 'riwayat_status';

    public $timestamps = false; // pakai kolom changed_at sendiri

    protected $fillable = [
        'laporan_id',
        'admin_id',
        'status_lama',
        'status_baru',
        'catatan',
    ];

    // Relasi: riwayat milik satu laporan
    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }

    // Relasi: riwayat dicatat oleh satu admin
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}