<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi_penitipan';

    protected $fillable = [
        'hewan_id',
        'user_id',
        'nomor_kandang',
        'tanggal_masuk',
        'tanggal_keluar',
        'paket_layanan',
        'grooming',
        'makanan_khusus',
        'total_biaya',
        'status',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'tanggal_keluar' => 'date',
        'grooming' => 'boolean',
    ];

    // Tarif per malam dan biaya tambahan (dalam Rupiah)
    public const PAKET = [
        'reguler' => 75000,
        'premium' => 150000,
    ];

    public const BIAYA_GROOMING = 100000;

    public const STATUS = [
        'aktif',
        'selesai',
        'dibatalkan',
    ];

    public function hewan()
    {
        return $this->belongsTo(Hewan::class, 'hewan_id');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    // Akses cepat jumlah malam lewat $reservasi->jumlah_malam
    public function getJumlahMalamAttribute()
{
    if (! $this->tanggal_masuk || ! $this->tanggal_keluar) {
        return 1;
    }

    $masuk = $this->tanggal_masuk->toDateString();
    $keluar = $this->tanggal_keluar->toDateString();

    return self::jumlahMalam($masuk, $keluar);
}

    // Hitung jumlah malam (minimal 1 malam)
    public static function jumlahMalam($masuk, $keluar)
    {
        $tglMasuk = Carbon::parse($masuk)->startOfDay();
        $tglKeluar = Carbon::parse($keluar)->startOfDay();

        $selisihHari = $tglMasuk->diffInDays($tglKeluar, false);
        $jumlahMalam = max(1, (int) $selisihHari);

        return $jumlahMalam;
    }

    // Hitung total biaya: (tarif paket x jumlah malam) + biaya grooming jika dipilih
    public static function hitungTotal($paket, $masuk, $keluar, $grooming)
    {
        $tarifPerMalam = self::PAKET[$paket] ?? 0;
        $jumlahMalam = self::jumlahMalam($masuk, $keluar);
        $biayaGrooming = $grooming ? self::BIAYA_GROOMING : 0;

        return ($tarifPerMalam * $jumlahMalam) + $biayaGrooming;
    }
}