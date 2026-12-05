@extends('layouts.app')

@section('title', $item->exists ? 'Ubah hewan' : 'Tambah hewan')

@section('content')
<h1 class="h4 mb-3">{{ $item->exists ? 'Ubah hewan' : 'Tambah hewan' }}</h1>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ $item->exists ? route('hewan.update', $item) : route('hewan.store') }}">
            @csrf

            @if ($item->exists)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label" for="pemilik_id">Pemilik</label>
                <select id="pemilik_id" name="pemilik_id" class="form-select @error('pemilik_id') is-invalid @enderror">
                    <option value="">Pilih pemilik</option>
                    @foreach ($pemilik as $p)
                        <option value="{{ $p->id }}" @selected(old('pemilik_id', $item->pemilik_id) == $p->id)>
                            {{ $p->nama }}
                        </option>
                    @endforeach
                </select>
                @error('pemilik_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="nama">Nama hewan</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama', $item->nama) }}"
                    class="form-control @error('nama') is-invalid @enderror"
                >
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="jenis">Jenis</label>
                    <select id="jenis" name="jenis" class="form-select @error('jenis') is-invalid @enderror">
                        <option value="">Pilih jenis</option>
                        @foreach (\App\Models\Hewan::JENIS as $j)
                            <option value="{{ $j }}" @selected(old('jenis', $item->jenis) == $j)>
                                {{ $j }}
                            </option>
                        @endforeach
                    </select>
                    @error('jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label" for="ras">Ras (opsional)</label>
                    <input
                        type="text"
                        id="ras"
                        name="ras"
                        value="{{ old('ras', $item->ras) }}"
                        class="form-control @error('ras') is-invalid @enderror"
                    >
                    @error('ras')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="catatan_khusus">Alergi / catatan khusus</label>
                <textarea
                    id="catatan_khusus"
                    name="catatan_khusus"
                    rows="3"
                    class="form-control @error('catatan_khusus') is-invalid @enderror"
                >{{ old('catatan_khusus', $item->catatan_khusus) }}</textarea>
                @error('catatan_khusus')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('hewan.index') }}" class="btn btn-link">Batal</a>
        </form>
    </div>
</div>
@endsection