<?php

namespace App\Http\Controllers;

use App\Models\MesinCuci;
use Illuminate\Http\Request;

class MesinCuciController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_mc001'         => 'required|string|max:100',
            'jenis'              => 'required|in:Mesin Cuci,Pengering',
            'merek'              => 'required|string|max:100',
            'kapasitas_kg'       => 'required|integer|min:1',
            'status_operasional' => 'required|in:Aktif,Maintenance',
        ];
    }

    private function labels(): array
    {
        return [
            'nama_mc001'         => 'nama mesin',
            'jenis'              => 'jenis',
            'merek'              => 'merek',
            'kapasitas_kg'       => 'kapasitas (kg)',
            'status_operasional' => 'status operasional',
        ];
    }

    public function index()
    {
        $mesincuci = MesinCuci::orderBy('id')->get();

        return view('modulB.mesin', compact('mesincuci'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), [], $this->labels());

        MesinCuci::create($validated);

        return redirect()
            ->route('mesincuci.index')
            ->with('success', 'Data mesin berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $edit_data = MesinCuci::findOrFail($id);
        $mesincuci = MesinCuci::orderBy('id')->get();

        return view('modulB.mesin', compact('mesincuci', 'edit_data'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate($this->rules(), [], $this->labels());

        $mesin = MesinCuci::findOrFail($id);
        $mesin->update($validated);

        return redirect()
            ->route('mesincuci.index')
            ->with('success', 'Data mesin berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        MesinCuci::findOrFail($id)->delete();

        return redirect()
            ->route('mesincuci.index')
            ->with('success', 'Data mesin berhasil dihapus.');
    }
}