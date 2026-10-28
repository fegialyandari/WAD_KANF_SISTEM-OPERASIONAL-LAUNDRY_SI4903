<?php namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // Menampilkan data supplier
    public function index()
    {
        $supplier = Supplier::all();

        return view('supplier', compact('supplier'));
    }

    // Menyimpan data supplier baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_supplier' => 'required|string|max:100',
            'alamat' => 'required|string|max:255',
            'no_telp' => 'required|string|max:20',
            'nama_produk' => 'required|string|max:100',
        ]);

        Supplier::create($data);

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Data supplier berhasil ditambahkan.');
    }

    // Menampilkan form edit supplier
    public function edit(Supplier $supplier)
    {
        return view('supplier', [
            'supplier' => Supplier::all(),
            'editData' => $supplier,
        ]);
    }

    // Memperbarui data supplier
    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'nama_supplier' => 'required|string|max:100',
            'alamat' => 'required|string|max:255',
            'no_telp' => 'required|string|max:20',
            'nama_produk' => 'required|string|max:100',
        ]);

        $supplier->update($data);

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Data supplier berhasil diperbarui.');
    }

    // Menghapus data supplier
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Data supplier berhasil dihapus.');
    }
}
