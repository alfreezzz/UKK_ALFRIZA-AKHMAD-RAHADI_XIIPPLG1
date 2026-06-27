<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gaji extends Model
{
    protected $table = 'gajis';

    protected $fillable = [
        'karyawan_id',
        'gaji_pokok',
        'lembur',
        'total_penghasilan',
        'pinjaman_karyawan',
        'total_potongan',
        'gaji_bersih',
        'periode_id',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id');
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }
}
