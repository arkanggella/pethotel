<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\Pemilik;
use Illuminate\Http\Request;

class HewanController extends Controller
{
    private function rules()
    {
        return [
            'pemilik_id' => 'required|exists:pemilik_hewan,id',
            'nama' => 'required|string|max:100',
            'jenis' => 'required|string|max:50',
            'ras' => 'nullable|string|max:100',
            'catatan_khusus' => 'nullable|string|max:1000',
        ];
    }

    public function index(Request $request)
    {
        $query = Hewan::with('pemilik');

        if ($request->filled('q')) {
            $cari = $request->q;
            $query->where(function ($sub) use ($cari) {
                $sub->where('nama', 'like', '%' . $cari . '%')
                    ->orWhere('jenis', 'like', '%' . $cari . '%')
                    ->orWhere('ras', 'like', '%' . $cari . '%')
                    ->orWhereHas('pemilik', function ($pq) use ($cari) {
                        $pq->where('nama', 'like', '%' . $cari . '%');
                    });
            });
        }

        $data = $query->latest()->paginate(10)->withQueryString();

        return view('hewan.index', compact('data'));
    }

    public function create(Request $request)
    {
        $item = new Hewan();
        $item->pemilik_id = $request->query('pemilik_id');

        $pemilik = Pemilik::orderBy('nama')->get();

        return view('hewan.form', compact('item', 'pemilik'));
    }

    public function store(Request $request)
    {
        $validasi = $request->validate($this->rules());
        Hewan::create($validasi);

        return redirect()->route('hewan.index')
            ->with('success', 'Hewan berhasil ditambahkan.');
    }

    public function edit(Hewan $hewan)
    {
        $item = $hewan;
        $pemilik = Pemilik::orderBy('nama')->get();

        return view('hewan.form', compact('item', 'pemilik'));
    }

    public function update(Request $request, Hewan $hewan)
    {
        $validasi = $request->validate($this->rules());
        $hewan->update($validasi);

        return redirect()->route('hewan.index')
            ->with('success', 'Data hewan diperbarui.');
    }

    public function destroy(Hewan $hewan)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya admin yang boleh menghapus data hewan.');
        }

        $punyaReservasiAktif = $hewan->reservasi()
            ->where('status', 'aktif')
            ->exists();

        if ($punyaReservasiAktif) {
            return back()->with('error', 'Hewan tidak dapat dihapus karena masih memiliki reservasi aktif.');
        }

        $hewan->delete();

        return redirect()->route('hewan.index')
            ->with('success', 'Hewan beserta riwayat reservasinya dihapus.');
    }
}