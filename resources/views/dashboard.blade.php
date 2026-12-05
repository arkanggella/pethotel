@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h4 mb-0">Dashboard</h1>
        <div class="text-muted small">{{ now()->translatedFormat('l, d F Y') }}</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('reservasi.create') }}" class="btn btn-success">+ Reservasi baru</a>
        <a href="{{ route('pemilik.create') }}" class="btn btn-outline-success">+ Pemilik</a>
        <a href="{{ route('hewan.create') }}" class="btn btn-outline-success">+ Hewan</a>
    </div>
</div>

@php
    $warnaCheckout = $jmlPerluCheckout > 0 ? 'danger' : 'secondary';
    $teksPendapatan = 'Rp ' . number_format($pendapatanBulanIni, 0, ',', '.');
    $teksTotalSelesai = 'Total pendapatan selesai: Rp ' . number_format($pendapatan, 0, ',', '.');
@endphp

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm border-start border-4 border-primary">
            <div class="card-body">
                <div class="text-muted small">Pemilik terdaftar</div>
                <div class="fs-3 fw-semibold">{{ $jmlPemilik }}</div>
                <div class="text-muted small">Total data pemilik</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm border-start border-4 border-info">
            <div class="card-body">
                <div class="text-muted small">Hewan terdaftar</div>
                <div class="fs-3 fw-semibold">{{ $jmlHewan }}</div>
                <div class="text-muted small">Total data hewan</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm border-start border-4 border-success">
            <div class="card-body">
                <div class="text-muted small">Sedang menginap</div>
                <div class="fs-3 fw-semibold">{{ $jmlMenginap }}</div>
                <div class="text-muted small">Sudah check-in, belum check-out</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm border-start border-4 border-secondary">
            <div class="card-body">
                <div class="text-muted small">Akan check-in</div>
                <div class="fs-3 fw-semibold">{{ $jmlAkanDatang }}</div>
                <div class="text-muted small">Reservasi aktif jadwal mendatang</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm border-start border-4 border-{{ $warnaCheckout }}">
            <div class="card-body">
                <div class="text-muted small">Perlu check-out</div>
                <div class="fs-3 fw-semibold">{{ $jmlPerluCheckout }}</div>
                <div class="text-muted small">Jadwal keluar hari ini / terlewat</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm border-start border-4 border-warning">
            <div class="card-body">
                <div class="text-muted small">Pendapatan bulan ini</div>
                <div class="fs-3 fw-semibold">{{ $teksPendapatan }}</div>
                <div class="text-muted small">{{ $teksTotalSelesai }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">Hewan yang sedang menginap</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Hewan</th>
                    <th>Pemilik</th>
                    <th>Kandang</th>
                    <th>Check-out</th>
                    <th>Makanan khusus</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($menginap as $r)
                    <tr>
                        <td>
                            {{ $r->hewan->nama }}
                            <small class="text-muted">({{ $r->hewan->jenis }})</small>
                        </td>
                        <td>
                            {{ $r->hewan->pemilik->nama }}
                            <br>
                            <small class="text-muted">{{ $r->hewan->pemilik->no_hp }}</small>
                        </td>
                        <td>
                            <span class="badge text-bg-dark">{{ $r->nomor_kandang }}</span>
                        </td>
                        <td>
                            {{ $r->tanggal_keluar->format('d/m/Y') }}
                            @if ($r->tanggal_keluar->isToday())
                                <span class="badge text-bg-warning">Hari ini</span>
                            @elseif ($r->tanggal_keluar->isPast())
                                <span class="badge text-bg-danger">Terlewat</span>
                            @endif
                        </td>
                        <td>{{ $r->makanan_khusus ?: '-' }}</td>
                        <td>{{ $r->hewan->catatan_khusus ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada hewan yang menginap. <a href="{{ route('reservasi.create') }}">Buat reservasi</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Jadwal check-in mendatang</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Hewan</th>
                    <th>Pemilik</th>
                    <th>Kandang</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Paket</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($akanDatang as $r)
                    @php
                        $labelPaket = ucfirst($r->paket_layanan);
                        if ($r->grooming) {
                            $labelPaket .= ' + Grooming';
                        }
                    @endphp
                    <tr>
                        <td>
                            {{ $r->hewan->nama }}
                            <small class="text-muted">({{ $r->hewan->jenis }})</small>
                        </td>
                        <td>{{ $r->hewan->pemilik->nama }}</td>
                        <td>
                            <span class="badge text-bg-dark">{{ $r->nomor_kandang }}</span>
                        </td>
                        <td>{{ $r->tanggal_masuk->format('d/m/Y') }}</td>
                        <td>{{ $r->tanggal_keluar->format('d/m/Y') }}</td>
                        <td>{{ $labelPaket }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Tidak ada jadwal check-in mendatang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection