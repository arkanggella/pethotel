@extends('layouts.app')

@section('title', 'Pemilik')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Pemilik Hewan</h1>
    <a href="{{ route('pemilik.create') }}" class="btn btn-success">Tambah pemilik</a>
</div>

<form class="input-group mb-3" method="GET" action="{{ route('pemilik.index') }}">
    <input
        type="text"
        name="q"
        value="{{ request('q') }}"
        class="form-control"
        placeholder="Cari nama, no. HP, atau email pemilik..."
    >
    <button type="submit" class="btn btn-outline-secondary">Cari</button>

    @if (request('q'))
        <a href="{{ route('pemilik.index') }}" class="btn btn-outline-secondary">Reset</a>
    @endif
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>No. HP</th>
                    <th>Email</th>
                    <th>Hewan</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $p)
                    <tr>
                        <td>
                            {{ $p->nama }}
                            @if ($p->alamat)
                                <br>
                                <small class="text-muted">{{ $p->alamat }}</small>
                            @endif
                        </td>
                        <td>{{ $p->no_hp }}</td>
                        <td>{{ $p->email ?: '-' }}</td>
                        <td>
                            <span class="badge text-bg-secondary">{{ $p->hewan_count }}</span>
                            <small class="text-muted">{{ $p->hewan->pluck('nama')->join(', ') }}</small>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('hewan.create', ['pemilik_id' => $p->id]) }}" class="btn btn-sm btn-outline-success">
                                + Hewan
                            </a>
                            <a href="{{ route('pemilik.edit', $p) }}" class="btn btn-sm btn-outline-primary">
                                Ubah
                            </a>

                            @can('admin')
                                <form
                                    method="POST"
                                    action="{{ route('pemilik.destroy', $p) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('Hapus pemilik ini beserta seluruh hewan dan riwayat reservasinya?')"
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
                            Belum ada data pemilik.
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