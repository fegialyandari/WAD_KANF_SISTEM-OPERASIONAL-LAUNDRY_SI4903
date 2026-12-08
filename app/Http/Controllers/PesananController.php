<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    private function rules(): array
    {
        return [
            'nama'     => 'required|string|max:100',
            'whatsapp' => 'required|string|max:20',
            'layanan'  => 'required|in:Reguler,Express,Kilat',
            'berat'    => 'required|integer|min:1',
        ];
    }

    public function index()
    {
        $pesanan = Pesanan::orderBy('id', 'desc')->get();

        return view('modulA.pesanan', compact('pesanan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        Pesanan::create($data);

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil ditambahkan.');
    }

    public function edit(Pesanan $pesanan)
    {
        return view('modulA.pesanan', [
            'pesanan'  => Pesanan::orderBy('id', 'desc')->get(),
            'editData' => $pesanan,
        ]);
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate($this->rules());

        $pesanan->update($data);

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }
}
