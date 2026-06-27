<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Periode extends Model
{
    protected $table = 'periodes';

    protected $fillable = [
        'periode_awal',
        'periode_akhir',
    ];

    public function gajis()
    {
        return $this->hasMany(Gaji::class, 'periode_id');
    }
}
