@extends('layouts.app')

@section('title', 'Reservasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Reservasi Penitipan</h1>
    <a href="{{ route('reservasi.create') }}" class="btn btn-success">Buat reservasi</a>
</div>

<form class="row g-2 mb-3" method="GET" action="{{ route('reservasi.index') }}">
    <div class="col-auto">
        <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach (\App\Models\Reservasi::STATUS as $s)
                <option value="{{ $s }}" @selected(request('status') == $s)>
                    {{ ucfirst($s) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-5">
        <div class="input-group">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                class="form-control"
                placeholder="Cari nama hewan, pemilik, atau no. kandang..."
            >
            <button type="submit" class="btn btn-outline-secondary">Cari</button>

            @if (request('q') || request('status'))
                <a href="{{ route('reservasi.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Hewan</th>
                    <th>Kandang</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Lama</th>
                    <th>Paket</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $r)
                    @php
                        $labelPaket = ucfirst($r->paket_layanan);
                        if ($r->grooming) {
                            $labelPaket .= ' + Grooming';
                        }

                        $warnaStatus = 'light';
                        if ($r->status === 'aktif') {
                            $warnaStatus = 'success';
                        } elseif ($r->status === 'selesai') {
                            $warnaStatus = 'secondary';
                        } elseif ($r->status === 'dibatalkan') {
                            $warnaStatus = 'danger';
                        }
                    @endphp
                    <tr>
                        <td>
                            {{ $r->hewan->nama }}
                            <br>
                            <small class="text-muted">{{ $r->hewan->pemilik->nama }}</small>
                        </td>
                        <td>
                            <span class="badge text-bg-dark">{{ $r->nomor_kandang }}</span>
                        </td>
                        <td>{{ $r->tanggal_masuk->format('d/m/Y') }}</td>
                        <td>{{ $r->tanggal_keluar->format('d/m/Y') }}</td>
                        <td>{{ $r->jumlah_malam }} malam</td>
                        <td>{{ $labelPaket }}</td>
                        <td>Rp {{ number_format($r->total_biaya, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge text-bg-{{ $warnaStatus }}">{{ $r->status }}</span>
                        </td>
                        <td class="text-end text-nowrap">
                            @if ($r->status === 'aktif')
                                <form
                                    method="POST"
                                    action="{{ route('reservasi.checkout', $r) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('Tandai reservasi ini selesai (check-out)?')"
                                >
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-success">Check-out</button>
                                </form>
                            @endif

                            <a href="{{ route('reservasi.edit', $r) }}" class="btn btn-sm btn-outline-primary">
                                Ubah
                            </a>

                            @can('admin')
                                <form
                                    method="POST"
                                    action="{{ route('reservasi.destroy', $r) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('Hapus reservasi ini?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            Belum ada reservasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $data->links() }}
</div>
@endsection