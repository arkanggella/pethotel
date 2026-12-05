<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hewan extends Model
{
    protected $table = 'hewan';

    protected $fillable = [
        'pemilik_id',
        'nama',
        'jenis',
        'ras',
        'catatan_khusus',
    ];

    public const JENIS = [
        'Kucing',
        'Anjing',
        'Kelinci',
        'Hamster',
        'Burung',
        'Lainnya',
    ];

    public function pemilik()
    {
        return $this->belongsTo(Pemilik::class, 'pemilik_id');
    }

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'hewan_id');
    }
}