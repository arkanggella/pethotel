@extends('layouts.app')

@section('title', $item->exists ? 'Ubah pemilik' : 'Tambah pemilik')

@section('content')
<h1 class="h4 mb-3">{{ $item->exists ? 'Ubah pemilik' : 'Tambah pemilik' }}</h1>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ $item->exists ? route('pemilik.update', $item) : route('pemilik.store') }}">
            @csrf

            @if ($item->exists)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label" for="nama">Nama</label>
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

            <div class="mb-3">
                <label class="form-label" for="no_hp">No. HP</label>
                <input
                    type="text"
                    id="no_hp"
                    name="no_hp"
                    value="{{ old('no_hp', $item->no_hp) }}"
                    class="form-control @error('no_hp') is-invalid @enderror"
                >
                @error('no_hp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Email (opsional)</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $item->email) }}"
                    class="form-control @error('email') is-invalid @enderror"
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="alamat">Alamat (opsional)</label>
                <input
                    type="text"
                    id="alamat"
                    name="alamat"
                    value="{{ old('alamat', $item->alamat) }}"
                    class="form-control @error('alamat') is-invalid @enderror"
                >
                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('pemilik.index') }}" class="btn btn-link">Batal</a>
        </form>
    </div>
</div>
@endsection