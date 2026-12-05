<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\Pemilik;
use App\Models\Reservasi;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = today()->toDateString();
        $bulanIni = today()->month;
        $tahunIni = today()->year;

        // Reservasi aktif yang sudah masuk hari ini atau sebelumnya
        $menginapQuery = Reservasi::aktif()
            ->where('tanggal_masuk', '<=', $hariIni);

        // Reservasi aktif yang jadwal masuknya setelah hari ini
        $akanDatangQuery = Reservasi::aktif()
            ->where('tanggal_masuk', '>', $hariIni);

        $data = [
            'jmlPemilik' => Pemilik::count(),
            'jmlHewan' => Hewan::count(),
            'jmlMenginap' => (clone $menginapQuery)->count(),
            'jmlAkanDatang' => (clone $akanDatangQuery)->count(),
            'jmlPerluCheckout' => (clone $menginapQuery)
                ->where('tanggal_keluar', '<=', $hariIni)
                ->count(),
            'pendapatan' => Reservasi::where('status', 'selesai')
                ->sum('total_biaya'),
            'pendapatanBulanIni' => Reservasi::where('status', 'selesai')
                ->whereYear('tanggal_keluar', $tahunIni)
                ->whereMonth('tanggal_keluar', $bulanIni)
                ->sum('total_biaya'),
            'menginap' => $menginapQuery
                ->with('hewan.pemilik')
                ->orderBy('tanggal_keluar')
                ->take(10)
                ->get(),
            'akanDatang' => $akanDatangQuery
                ->with('hewan.pemilik')
                ->orderBy('tanggal_masuk')
                ->take(5)
                ->get(),
        ];

        return view('dashboard', $data);
    }
}