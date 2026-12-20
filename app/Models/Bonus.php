<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bonus extends Model
{
    protected $table = 'bonus';

    protected $fillable = [
        'karyawan_id',
        'periode',
        'kehadiran',
        'keterlambatan',
        'lembur',
        'sikap',
        'utilitas_kehadiran',
        'utilitas_keterlambatan',
        'utilitas_lembur',
        'utilitas_sikap',
        'skor_kehadiran',
        'skor_keterlambatan',
        'skor_lembur',
        'skor_sikap',
        'nilai_akhir',
        'peringkat',
        'nominal_bonus',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id');
    }
}