<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'admin';

    // Tabel admin hanya punya created_at, tidak ada updated_at
    const UPDATED_AT = null;

    protected $fillable = [
        'id_admin',
        'password_hash',
        'nama_lengkap',
    ];

    protected $hidden = [
        'password_hash',
    ];

    // Laravel Auth pakai kolom "password" secara default
    // kita override agar pakai kolom "password_hash"
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    // Relasi: admin memproses banyak laporan
    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'admin_id');
    }

    // Relasi: admin mencatat banyak riwayat status
    public function riwayatStatus()
    {
        return $this->hasMany(RiwayatStatus::class, 'admin_id');
    }

    // Relasi: admin mengelola banyak barang selesai
    public function barangSelesai()
    {
        return $this->hasMany(BarangSelesai::class, 'admin_id');
    }

    // Relasi: admin melakukan banyak pencocokan (BARU)
    public function pencocokan()
    {
        return $this->hasMany(Pencocokan::class, 'admin_id');
    }
}