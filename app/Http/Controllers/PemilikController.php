<?php

namespace App\Http\Controllers;

use App\Models\Pemilik;
use Illuminate\Http\Request;

class PemilikController extends Controller
{
    private function rules($id = null)
    {
        $aturanEmail = 'nullable|email|max:255|unique:pemilik_hewan,email';
        if ($id) {
            $aturanEmail .= ',' . $id;
        }

        return [
            'nama' => 'required|string|max:100',
            'no_hp' => ['required', 'string', 'min:9', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'email' => $aturanEmail,
            'alamat' => 'nullable|string|max:255',
        ];
    }

    private function messages()
    {
        return [
            'no_hp.regex' => 'No. HP hanya boleh berisi angka, spasi, tanda + dan -.',
            'email.unique' => 'Email ini sudah dipakai pemilik lain.',
        ];
    }

    public function index(Request $request)
    {
        $query = Pemilik::withCount('hewan')
            ->with('hewan:id,pemilik_id,nama');

        if ($request->filled('q')) {
            $cari = $request->q;
            $query->where(function ($sub) use ($cari) {
                $sub->where('nama', 'like', '%' . $cari . '%')
                    ->orWhere('no_hp', 'like', '%' . $cari . '%')
                    ->orWhere('email', 'like', '%' . $cari . '%');
            });
        }

        $data = $query->latest()->paginate(10)->withQueryString();

        return view('pemilik.index', compact('data'));
    }

    public function create()
    {
        $item = new Pemilik();

        return view('pemilik.form', compact('item'));
    }

    public function store(Request $request)
    {
        $validasi = $request->validate($this->rules(), $this->messages());
        Pemilik::create($validasi);

        return redirect()->route('pemilik.index')
            ->with('success', 'Pemilik berhasil ditambahkan.');
    }

    public function edit(Pemilik $pemilik)
    {
        $item = $pemilik;

        return view('pemilik.form', compact('item'));
    }

    public function update(Request $request, Pemilik $pemilik)
    {
        $validasi = $request->validate($this->rules($pemilik->id), $this->messages());
        $pemilik->update($validasi);

        return redirect()->route('pemilik.index')
            ->with('success', 'Data pemilik diperbarui.');
    }

    public function destroy(Pemilik $pemilik)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya admin yang boleh menghapus data pemilik.');
        }

        // Jangan hapus jika masih ada hewan yang punya reservasi aktif
        $masihAktif = $pemilik->hewan()
            ->whereHas('reservasi', function ($q) {
                $q->where('status', 'aktif');
            })
            ->exists();

        if ($masihAktif) {
            return back()->with('error', 'Pemilik tidak dapat dihapus karena masih memiliki hewan dengan reservasi aktif.');
        }

        $pemilik->delete();

        return redirect()->route('pemilik.index')
            ->with('success', 'Pemilik beserta hewan dan riwayat reservasinya dihapus.');
    }
}