@extends('layouts.app')

@section('title', $item->exists ? 'Ubah reservasi' : 'Buat reservasi')

@section('content')
<h1 class="h4 mb-3">{{ $item->exists ? 'Ubah reservasi' : 'Buat reservasi' }}</h1>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ $item->exists ? route('reservasi.update', $item) : route('reservasi.store') }}">
            @csrf

            @if ($item->exists)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label" for="hewan_id">Hewan</label>
                <select id="hewan_id" name="hewan_id" class="form-select @error('hewan_id') is-invalid @enderror">
                    <option value="">Pilih hewan</option>
                    @foreach ($hewan as $h)
                        <option value="{{ $h->id }}" @selected(old('hewan_id', $item->hewan_id) == $h->id)>
                            {{ $h->nama }} ({{ $h->pemilik->nama }})
                        </option>
                    @endforeach
                </select>
                @error('hewan_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="nomor_kandang">Nomor kandang</label>
                    <input
                        type="text"
                        id="nomor_kandang"
                        name="nomor_kandang"
                        value="{{ old('nomor_kandang', $item->nomor_kandang) }}"
                        class="form-control @error('nomor_kandang') is-invalid @enderror"
                        placeholder="K-01"
                    >
                    @error('nomor_kandang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label" for="tanggal_masuk">Tanggal masuk</label>
                    <input
                        type="date"
                        id="tanggal_masuk"
                        name="tanggal_masuk"
                        value="{{ old('tanggal_masuk', optional($item->tanggal_masuk)->format('Y-m-d')) }}"
                        class="form-control @error('tanggal_masuk') is-invalid @enderror"
                    >
                    @error('tanggal_masuk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label" for="tanggal_keluar">Tanggal keluar</label>
                    <input
                        type="date"
                        id="tanggal_keluar"
                        name="tanggal_keluar"
                        value="{{ old('tanggal_keluar', optional($item->tanggal_keluar)->format('Y-m-d')) }}"
                        class="form-control @error('tanggal_keluar') is-invalid @enderror"
                    >
                    @error('tanggal_keluar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="paket_layanan">Paket layanan</label>
                <select id="paket_layanan" name="paket_layanan" class="form-select @error('paket_layanan') is-invalid @enderror">
                    @foreach (\App\Models\Reservasi::PAKET as $k => $tarif)
                        <option value="{{ $k }}" @selected(old('paket_layanan', $item->paket_layanan) == $k)>
                            {{ ucfirst($k) }} - Rp {{ number_format($tarif, 0, ',', '.') }}/malam
                        </option>
                    @endforeach
                </select>
                @error('paket_layanan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-3">
                <input type="hidden" name="grooming" value="0">
                <input
                    class="form-check-input"
                    type="checkbox"
                    name="grooming"
                    id="grooming"
                    value="1"
                    @checked(old('grooming', $item->grooming))
                >
                <label class="form-check-label" for="grooming">
                    Tambah grooming (+ Rp {{ number_format(\App\Models\Reservasi::BIAYA_GROOMING, 0, ',', '.') }})
                </label>
            </div>

            <div class="mb-3">
                <label class="form-label" for="makanan_khusus">Makanan khusus dari pemilik</label>
                <textarea
                    id="makanan_khusus"
                    name="makanan_khusus"
                    rows="2"
                    class="form-control @error('makanan_khusus') is-invalid @enderror"
                >{{ old('makanan_khusus', $item->makanan_khusus) }}</textarea>
                @error('makanan_khusus')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            @if ($item->exists)
                <div class="mb-3">
                    <label class="form-label" for="status">Status</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                        @foreach (\App\Models\Reservasi::STATUS as $s)
                            <option value="{{ $s }}" @selected(old('status', $item->status) == $s)>
                                {{ ucfirst($s) }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            @endif

            <div class="alert alert-light border py-2 mb-3 small">
                Estimasi total biaya: <strong id="estimasi_total">Rp 0</strong>
                <span class="text-muted">(<span id="estimasi_malam">1</span> malam × tarif paket + grooming)</span>
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('reservasi.index') }}" class="btn btn-link">Batal</a>
        </form>
    </div>
</div>

<script>
(function () {
    const tarifPaket = @json(\App\Models\Reservasi::PAKET);
    const biayaGrooming = {{ \App\Models\Reservasi::BIAYA_GROOMING }};
    const elMasuk = document.getElementById('tanggal_masuk');
    const elKeluar = document.getElementById('tanggal_keluar');
    const elPaket = document.getElementById('paket_layanan');
    const elGrooming = document.getElementById('grooming');
    const elOut = document.getElementById('estimasi_total');
    const elMalam = document.getElementById('estimasi_malam');

    function duaDigit(angka) {
        return String(angka).padStart(2, '0');
    }

    function tambahHari(tgl, jumlahHari) {
        const tanggal = new Date(tgl + 'T00:00:00');
        tanggal.setDate(tanggal.getDate() + jumlahHari);
        const tahun = tanggal.getFullYear();
        const bulan = duaDigit(tanggal.getMonth() + 1);
        const hari = duaDigit(tanggal.getDate());
        return tahun + '-' + bulan + '-' + hari;
    }

    function hitung() {
        if (elMasuk.value) {
            elKeluar.min = tambahHari(elMasuk.value, 1);
        }

        const tarif = tarifPaket[elPaket.value] || 0;
        let malam = 1;

        if (elMasuk.value && elKeluar.value) {
            const selisihHari = Math.round((new Date(elKeluar.value) - new Date(elMasuk.value)) / 86400000);
            malam = Math.max(1, selisihHari);
        }

        const biayaGroomingAktif = elGrooming.checked ? biayaGrooming : 0;
        const total = (tarif * malam) + biayaGroomingAktif;

        elMalam.textContent = malam;
        elOut.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    const inputs = [elMasuk, elKeluar, elPaket, elGrooming];
    for (let i = 0; i < inputs.length; i++) {
        inputs[i].addEventListener('change', hitung);
    }

    hitung();
})();
</script>
@endsection