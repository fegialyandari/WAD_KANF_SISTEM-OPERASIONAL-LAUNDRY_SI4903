<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_pelanggan' => 'required|string|max:255',
            'nomor_telepon'  => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'catatan_khusus' => 'nullable|string',
        ];
    }

    private function messages(): array
    {
        return [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'nomor_telepon.required'  => 'Nomor telepon wajib diisi.',
            'nomor_telepon.regex'     => 'Nomor telepon hanya boleh berisi angka, spasi, tanda + dan -.',
        ];
    }

    public function index()
    {
        $pelanggan = Pelanggan::orderBy('id_pelanggan', 'asc')->get();

        return view('modulC.pelanggan', compact('pelanggan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        Pelanggan::create($data);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $edit_data = Pelanggan::findOrFail($id);
        $pelanggan = Pelanggan::orderBy('id_pelanggan', 'asc')->get();

        return view('modulC.pelanggan', compact('pelanggan', 'edit_data'));
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate($this->rules(), $this->messages());

        Pelanggan::findOrFail($id)->update($data);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diubah.');
    }

    public function destroy(string $id)
    {
        Pelanggan::findOrFail($id)->delete();

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
