
@extends('layouts.app')

@section('title', 'Stok Bahan Pembersih')

@section('content')

<div class="judul">
    <h1>Sistem Operasional Laundry</h1>
    <h3>Data pengelolaan stok bahan selama operasional laundry</h3>
</div>

@if(session('success'))
    <div class="card">
        <p>{{ session('success') }}</p>
    </div>
@endif

@if($errors->any())
    <div class="card">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(auth()->user()->role === 'admin')
<div class="card">
    <h3>{{ isset($edit_data) ? 'Edit Bahan Pembersih' : 'Tambah Bahan Pembersih Baru' }}</h3>

    <form action="{{ isset($edit_data) ? route('bahan.update', $edit_data->id) : route('bahan.store') }}" method="POST">
        @csrf

        @if(isset($edit_data))
            @method('PUT')
        @endif

        <div class="form-group">
            <label>Nama Bahan:</label>
            <input type="text" name="nama_bahan" value="{{ old('nama_bahan', $edit_data->nama_bahan ?? '') }}" required>
        </div>

        <div class="form-group">
            <label>Jenis Bahan (Deterjen/Pewangi/Pelembut):</label>
            <input type="text" name="jenis_bahan" value="{{ old('jenis_bahan', $edit_data->jenis_bahan ?? '') }}" required>
        </div>

        <div class="form-group">
            <label>Stok:</label>
            <input type="number" name="stok" value="{{ old('stok', $edit_data->stok ?? '') }}" required>
        </div>

        <div class="form-group">
            <label>Satuan Stok (ml/kg/botol):</label>
            <input type="text" name="satuan_stok" value="{{ old('satuan_stok', $edit_data->satuan_stok ?? '') }}" required>
        </div>

        <button type="submit" class="btn-primary">
            {{ isset($edit_data) ? 'Simpan Perubahan' : 'Simpan Bahan' }}
        </button>

        @if(isset($edit_data))
            <a href="{{ route('bahan.index') }}" class="btn-danger cancel-link">Batal</a>
        @endif
    </form>
</div>
@endif

<div class="card" style="margin-top:20px;">
    <h3>Tabel Stok Bahan Pembersih</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Bahan</th>
                <th>Jenis</th>
                <th>Stok</th>
                <th>Satuan</th>
                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse($bahan as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->nama_bahan }}</td>
                <td>{{ $row->jenis_bahan }}</td>
                <td>{{ $row->stok }}</td>
                <td>{{ $row->satuan_stok }}</td>

                @if(auth()->user()->role === 'admin')
                <td>
                    <a href="{{ route('bahan.edit', $row->id) }}" class="btn-warning">Edit</a>

                    <form action="{{ route('bahan.destroy', $row->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Hapus</button>
                    </form>
                </td>
                @endif
            </tr>

            @empty
            <tr>
                <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}" style="text-align:center;">
                    Belum ada data bahan pembersih.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
