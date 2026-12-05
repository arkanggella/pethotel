<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemilik extends Model
{
    protected $table = 'pemilik_hewan';

    protected $fillable = [
        'nama',
        'no_hp',
        'email',
        'alamat',
    ];

    public function hewan()
    {
        return $this->hasMany(Hewan::class, 'pemilik_id');
    }
}