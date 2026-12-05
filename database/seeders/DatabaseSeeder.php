<?php

namespace Database\Seeders;

use App\Models\Hewan;
use App\Models\Pemilik;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Akun pengguna (password: "password")
        $admin = User::updateOrCreate(
            ['email' => 'admin@pethotel.test'],
            [
                'name' => 'Admin Pet Hotel',
                'password' => 'password',
                'role' => 'admin',
                'no_hp' => '081200000001',
            ]
        );

        $pengasuh = User::updateOrCreate(
            ['email' => 'pengasuh@pethotel.test'],
            [
                'name' => 'Pengasuh Budi',
                'password' => 'password',
                'role' => 'pengasuh',
                'no_hp' => '081200000002',
            ]
        );

        // 2. Data pemilik hewan
        $dataPemilik = [
            'siti'   => ['Siti Rahma',     '081234567890', 'siti@example.com',   'Jl. Dago No. 10, Bandung'],
            'andi'   => ['Andi Pratama',   '085711122233', 'andi@example.com',   'Jl. Setiabudi No. 5, Bandung'],
            'dewi'   => ['Dewi Lestari',   '081377788899', 'dewi@example.com',   'Jl. Cihampelas No. 77, Bandung'],
            'rizky'  => ['Rizky Ramadhan', '082122233344', 'rizky@example.com',  'Jl. Buah Batu No. 21, Bandung'],
            'maya'   => ['Maya Anggraini', '087855566677', null,                 'Jl. Riau No. 3, Bandung'],
            'hendra' => ['Hendra Wijaya',  '081911100022', 'hendra@example.com', 'Jl. Pasteur No. 45, Bandung'],
        ];

        $pemilik = [];
        foreach ($dataPemilik as $key => $row) {
            $pemilik[$key] = Pemilik::firstOrCreate(
                [
                    'nama' => $row[0],
                    'no_hp' => $row[1],
                ],
                [
                    'email' => $row[2],
                    'alamat' => $row[3],
                ]
            );
        }

        // 3. Data hewan
        $dataHewan = [
            'mochi' => ['siti',   'Mochi', 'Kucing',  'Persia',           'Alergi seafood'],
            'luna'  => ['siti',   'Luna',  'Kucing',  'Anggora',          null],
            'rocky' => ['andi',   'Rocky', 'Anjing',  'Golden Retriever', 'Takut suara petir'],
            'bruno' => ['dewi',   'Bruno', 'Anjing',  'Pomeranian',       'Perlu obat kulit 1x sehari'],
            'milo'  => ['rizky',  'Milo',  'Kucing',  'Domestik',         null],
            'kopi'  => ['maya',   'Kopi',  'Kelinci', 'Holland Lop',      'Hanya makan hay dan wortel'],
            'nala'  => ['hendra', 'Nala',  'Anjing',  'Husky',            'Tidak boleh dikandangkan bersama anjing lain'],
            'coco'  => ['dewi',   'Coco',  'Burung',  'Lovebird',         null],
            'bolu'  => ['rizky',  'Bolu',  'Hamster', 'Syrian',           null],
        ];

        $hewan = [];
        foreach ($dataHewan as $key => $row) {
            $idPemilik = $pemilik[$row[0]]->id;

            $hewan[$key] = Hewan::firstOrCreate(
                [
                    'pemilik_id' => $idPemilik,
                    'nama' => $row[1],
                ],
                [
                    'jenis' => $row[2],
                    'ras' => $row[3],
                    'catatan_khusus' => $row[4],
                ]
            );
        }

        // 4. Data reservasi penitipan (tanggal relatif terhadap hari ini)
        $buatReservasi = function ($hewanKey, $kandang, $plusMasuk, $plusKeluar, $paket, $grooming, $status, $makanan, $petugas) use ($hewan) {
            $tglMasuk = now()->addDays($plusMasuk)->toDateString();
            $tglKeluar = now()->addDays($plusKeluar)->toDateString();
            $totalBiaya = Reservasi::hitungTotal($paket, $tglMasuk, $tglKeluar, $grooming);

            Reservasi::firstOrCreate(
                [
                    'hewan_id' => $hewan[$hewanKey]->id,
                    'nomor_kandang' => $kandang,
                    'tanggal_masuk' => $tglMasuk,
                ],
                [
                    'user_id' => $petugas->id,
                    'tanggal_keluar' => $tglKeluar,
                    'paket_layanan' => $paket,
                    'grooming' => $grooming,
                    'makanan_khusus' => $makanan,
                    'total_biaya' => $totalBiaya,
                    'status' => $status,
                ]
            );
        };

        // Sedang menginap
        $buatReservasi('mochi', 'K-01', -1,  2, 'premium', true,  'aktif',      'Royal Canin Persian, 2x sehari',        $admin);
        $buatReservasi('rocky', 'K-02',  0,  4, 'reguler', false, 'aktif',      'Dry food 300 g, pagi & sore',           $pengasuh);
        $buatReservasi('luna',  'K-03', -2,  1, 'reguler', true,  'aktif',      null,                                    $pengasuh);
        $buatReservasi('bruno', 'K-04', -3,  0, 'premium', false, 'aktif',      'Makanan basah + obat kulit setelah makan', $admin);

        // Jadwal mendatang
        $buatReservasi('kopi',  'K-01',  3,  6, 'reguler', false, 'aktif',      'Hay timothy + wortel',                  $admin);
        $buatReservasi('milo',  'K-02',  5,  8, 'premium', true,  'aktif',      null,                                    $pengasuh);

        // Riwayat selesai
        $buatReservasi('rocky', 'K-05', -12, -9, 'reguler', false, 'selesai',   null,                                    $admin);
        $buatReservasi('nala',  'K-06', -10, -5, 'premium', true,  'selesai',   'Raw food (sudah dibekukan pemilik)',    $admin);
        $buatReservasi('coco',  'K-07', -7,  -4, 'reguler', false, 'selesai',   'Biji-bijian campur',                    $pengasuh);

        // Dibatalkan
        $buatReservasi('bolu',  'K-08', -6,  -3, 'reguler', false, 'dibatalkan', null,                                   $pengasuh);
    }
}