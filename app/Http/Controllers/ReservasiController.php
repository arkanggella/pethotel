<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    private function rules($pakaiStatus = false)
    {
        $aturan = [
            'hewan_id' => 'required|exists:hewan,id',
            'nomor_kandang' => ['required', 'string', 'max:10', 'regex:/^[A-Za-z0-9\-]+$/'],
            'tanggal_masuk' => 'required|date',
            'tanggal_keluar' => 'required|date|after:tanggal_masuk',
            'paket_layanan' => 'required|string|max:50',
            'grooming' => 'required|boolean',
            'makanan_khusus' => 'nullable|string|max:1000',
        ];

        if ($pakaiStatus) {
            $aturan['status'] = 'required|in:aktif,selesai,batal';
        }

        return $aturan;
    }

    private function messages()
    {
        return [
            'nomor_kandang.regex' => 'Nomor kandang hanya boleh berisi huruf, angka, dan tanda "-" (contoh: K-01).',
            'tanggal_keluar.after' => 'Tanggal keluar harus setelah tanggal masuk (minimal 1 malam).',
        ];
    }

    // Cek apakah kandang sudah dipakai di tanggal yang beririsan
    private function kandangBentrok($data, $abaikanId = null)
    {
        $query = Reservasi::aktif()
            ->where('nomor_kandang', $data['nomor_kandang'])
            ->where('tanggal_masuk', '<', $data['tanggal_keluar'])
            ->where('tanggal_keluar', '>', $data['tanggal_masuk']);

        if ($abaikanId) {
            $query->where('id', '!=', $abaikanId);
        }

        return $query->exists();
    }

    private function errorBentrok()
    {
        return back()->withInput()->withErrors([
            'nomor_kandang' => 'Kandang ini sudah terisi pada rentang tanggal tersebut. Pilih kandang atau tanggal lain.',
        ]);
    }

    public function index(Request $request)
    {
        $query = Reservasi::with('hewan.pemilik');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $cari = $request->q;
            $query->where(function ($sub) use ($cari) {
                $sub->where('nomor_kandang', 'like', '%' . $cari . '%')
                    ->orWhereHas('hewan', function ($hq) use ($cari) {
                        $hq->where('nama', 'like', '%' . $cari . '%')
                            ->orWhereHas('pemilik', function ($pq) use ($cari) {
                                $pq->where('nama', 'like', '%' . $cari . '%');
                            });
                    });
            });
        }

        $data = $query->latest('tanggal_masuk')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('reservasi.index', compact('data'));
    }

    public function create(Request $request)
    {
        $item = new Reservasi();
        $item->hewan_id = $request->query('hewan_id');

        $hewan = Hewan::with('pemilik')->orderBy('nama')->get();

        return view('reservasi.form', compact('item', 'hewan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(false), $this->messages());
        $data['nomor_kandang'] = strtoupper(trim($data['nomor_kandang']));

        if ($this->kandangBentrok($data)) {
            return $this->errorBentrok();
        }

        $data['grooming'] = (bool) $data['grooming'];
        $data['total_biaya'] = Reservasi::hitungTotal(
            $data['paket_layanan'],
            $data['tanggal_masuk'],
            $data['tanggal_keluar'],
            $data['grooming']
        );
        $data['user_id'] = auth()->id();
        $data['status'] = 'aktif';

        Reservasi::create($data);

        return redirect()->route('reservasi.index')
            ->with('success', 'Reservasi berhasil dibuat. Total biaya: Rp ' . number_format($data['total_biaya'], 0, ',', '.'));
    }

    public function edit(Reservasi $reservasi)
    {
        $item = $reservasi;
        $hewan = Hewan::with('pemilik')->orderBy('nama')->get();

        return view('reservasi.form', compact('item', 'hewan'));
    }

    public function update(Request $request, Reservasi $reservasi)
    {
        $data = $request->validate($this->rules(true), $this->messages());
        $data['nomor_kandang'] = strtoupper(trim($data['nomor_kandang']));

        if ($data['status'] === 'aktif' && $this->kandangBentrok($data, $reservasi->id)) {
            return $this->errorBentrok();
        }

        $data['grooming'] = (bool) $data['grooming'];
        $data['total_biaya'] = Reservasi::hitungTotal(
            $data['paket_layanan'],
            $data['tanggal_masuk'],
            $data['tanggal_keluar'],
            $data['grooming']
        );

        $reservasi->update($data);

        return redirect()->route('reservasi.index')
            ->with('success', 'Reservasi diperbarui.');
    }

    public function checkout(Reservasi $reservasi)
    {
        if ($reservasi->status !== 'aktif') {
            return back()->with('error', 'Hanya reservasi berstatus aktif yang dapat di-check-out.');
        }

        $reservasi->update(['status' => 'selesai']);

        return back()->with('success', 'Check-out ' . $reservasi->hewan->nama . ' berhasil dicatat.');
    }

    public function destroy(Reservasi $reservasi)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya admin yang boleh menghapus data reservasi.');
        }

        $reservasi->delete();

        return redirect()->route('reservasi.index')
            ->with('success', 'Reservasi dihapus.');
    }
}