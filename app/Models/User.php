<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'user';

    // Tabel user hanya punya created_at, tidak ada updated_at
    const UPDATED_AT = null;

    protected $fillable = [
        'nama',
        'jenis_pengguna',   // Mahasiswa, Dosen, Staff, OB, Satpam
        'nim',              // nullable — hanya Mahasiswa
        'no_hp',            // nullable — untuk notifikasi laporan hilang
        'tanggal_lahir',    // dipakai sebagai kata sandi login
    ];

    protected $hidden = [
        'tanggal_lahir',    // disembunyikan seperti password
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // Override getAuthPassword agar login pakai tanggal_lahir
    public function getAuthPassword()
    {
        return $this->tanggal_lahir;
    }

    // Helper: cek apakah pelapor adalah mahasiswa
    public function isMahasiswa(): bool
    {
        return $this->jenis_pengguna === 'Mahasiswa';
    }

    // Relasi: satu user bisa punya banyak laporan
    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'user_id');
    }
}