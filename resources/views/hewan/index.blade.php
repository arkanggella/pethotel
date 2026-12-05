@extends('layouts.app')

@section('title', 'Hewan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Data Hewan</h1>
    <a href="{{ route('hewan.create') }}" class="btn btn-success">Tambah hewan</a>
</div>

<form class="input-group mb-3" method="GET" action="{{ route('hewan.index') }}">
    <input
        type="text"
        name="q"
        value="{{ request('q') }}"
        class="form-control"
        placeholder="Cari nama hewan, jenis, ras, atau nama pemilik..."
    >
    <button type="submit" class="btn btn-outline-secondary">Cari</button>

    @if (request('q'))
        <a href="{{ route('hewan.index') }}" class="btn btn-outline-secondary">Reset</a>
    @endif
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Jenis / Ras</th>
                    <th>Pemilik</th>
                    <th>Catatan khusus</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $h)
                    @php
                        $jenisRas = $h->jenis;
                        if ($h->ras) {
                            $jenisRas .= ' / ' . $h->ras;
                        }
                    @endphp
                    <tr>
                        <td>{{ $h->nama }}</td>
                        <td>{{ $jenisRas }}</td>
                        <td>{{ $h->pemilik->nama }}</td>
                        <td>{{ $h->catatan_khusus ?: '-' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('reservasi.create', ['hewan_id' => $h->id]) }}" class="btn btn-sm btn-outline-success">
                                Titipkan
                            </a>
                            <a href="{{ route('hewan.edit', $h) }}" class="btn btn-sm btn-outline-primary">
                                Ubah
                            </a>

                            @can('admin')
                                <form
                                    method="POST"
                                    action="{{ route('hewan.destroy', $h) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('Hapus hewan ini beserta riwayat reservasinya?')"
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
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada hewan. Tambahkan pemilik dulu, lalu hewannya.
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