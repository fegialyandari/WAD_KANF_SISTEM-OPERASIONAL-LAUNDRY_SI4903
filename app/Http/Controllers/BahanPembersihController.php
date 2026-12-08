<?php

namespace App\Http\Controllers;

use App\Models\BahanPembersih;
use Illuminate\Http\Request;

class BahanPembersihController extends Controller
{
    public function index()
    {
        $bahan = BahanPembersih::all();

        return view('modulD.bahan', compact('bahan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bahan' => 'required',
            'jenis_bahan' => 'required',
            'stok' => 'required|numeric',
            'satuan_stok' => 'required'
        ]);

        BahanPembersih::create($request->only([
            'nama_bahan',
            'jenis_bahan',
            'stok',
            'satuan_stok'
        ]));

        return redirect()->route('bahan.index');
    }

    public function edit(string $id)
    {
        $edit_data = BahanPembersih::findOrFail($id);
        $bahan = BahanPembersih::all();

        return view('modulD.bahan', compact('bahan', 'edit_data'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_bahan' => 'required',
            'jenis_bahan' => 'required',
            'stok' => 'required|numeric',
            'satuan_stok' => 'required'
        ]);

        $bahan = BahanPembersih::findOrFail($id);

        $bahan->update($request->only([
            'nama_bahan',
            'jenis_bahan',
            'stok',
            'satuan_stok'
        ]));

        return redirect()->route('bahan.index');
    }

    public function destroy(string $id)
    {
        BahanPembersih::findOrFail($id)->delete();

        return redirect()->route('bahan.index');
    }
}