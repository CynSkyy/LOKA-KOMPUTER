<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan';

    protected $fillable = [
        'nama',
        'alamat',
        'no_hp',
        'tanggal_masuk',
    ];

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'karyawan_id');
    }

    public function user()
    {
    return $this->hasOne(User::class, 'karyawan_id');
    }
}