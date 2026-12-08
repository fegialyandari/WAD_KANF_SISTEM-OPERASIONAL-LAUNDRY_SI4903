
@extends('layouts.app')

@section('title', 'Data Supplier')

@section('content')

<div class="judul">
    <h1>Sistem Operasional Laundry</h1>
    <h3>Data Pengelolaan Supplier Deterjen</h3>
</div>

@if(session('success'))
    <div class="card">
        <p>{{ session('success') }}</p>
    </div>
@endif

@if($errors->any())
    <div class="card">
        <p>Data gagal diproses:</p>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(auth()->user()->role === 'admin')
<div class="card">
    <h2>{{ isset($editData) ? 'Edit Data Supplier' : 'Tambah Data Supplier' }}</h2>

    <form action="{{ isset($editData) ? route('supplier.update', $editData->id) : route('supplier.store') }}" method="POST">
        @csrf

        @if(isset($editData))
            @method('PUT')
        @endif

        <p>
            <label for="nama_supplier">Nama Supplier:</label><br>
            <input type="text" id="nama_supplier" name="nama_supplier" value="{{ old('nama_supplier', $editData->nama_supplier ?? '') }}" required>
        </p>

        <p>
            <label for="alamat">Alamat:</label><br>
            <input type="text" id="alamat" name="alamat" value="{{ old('alamat', $editData->alamat ?? '') }}" required>
        </p>

        <p>
            <label for="no_telp">No. Telp:</label><br>
            <input type="text" id="no_telp" name="no_telp" value="{{ old('no_telp', $editData->no_telp ?? '') }}" required>
        </p>

        <p>
            <label for="nama_produk">Nama Produk:</label><br>
            <input type="text" id="nama_produk" name="nama_produk" value="{{ old('nama_produk', $editData->nama_produk ?? '') }}" required>
        </p>

        <button type="submit">
            {{ isset($editData) ? 'Simpan Perubahan' : 'Tambah Supplier' }}
        </button>

        @if(isset($editData))
            <a href="{{ route('supplier.index') }}" class="btn-danger cancel-link">Batal</a>
        @endif
    </form>
</div>
@endif

<div class="card" style="margin-top:20px;">
    <h2>Data Supplier Deterjen</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Supplier</th>
                <th>Alamat</th>
                <th>No. Telp</th>
                <th>Nama Produk</th>
                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse($supplier as $index => $data)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $data->nama_supplier }}</td>
                <td>{{ $data->alamat }}</td>
                <td>{{ $data->no_telp }}</td>
                <td>{{ $data->nama_produk }}</td>

                @if(auth()->user()->role === 'admin')
                <td>
                    <a href="{{ route('supplier.edit', $data->id) }}" class="btn-warning">Edit</a>

                    <form action="{{ route('supplier.destroy', $data->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data supplier ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Hapus</button>
                    </form>
                </td>
                @endif
            </tr>

            @empty
            <tr>
                <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}">
                    Belum ada data supplier.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
