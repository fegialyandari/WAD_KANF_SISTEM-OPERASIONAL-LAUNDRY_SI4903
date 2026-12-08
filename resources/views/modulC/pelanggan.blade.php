@extends('layouts.app')

@section('title', 'Data Pelanggan')

@section('content')

<div class="judul">
    <h1>Sistem Operasional Laundry</h1>
    <h3>Pengelolaan biodata pelanggan, nomor telepon, dan catatan penanganan khusus pakaian</h3>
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
    <h3>{{ isset($edit_data) ? 'Edit Data Pelanggan' : 'Tambah Pelanggan Baru' }}</h3>

    <form action="{{ isset($edit_data) ? route('pelanggan.update', $edit_data->id_pelanggan) : route('pelanggan.store') }}" method="POST">
        @csrf

        @if(isset($edit_data))
            @method('PUT')
        @endif

        <div class="form-group">
            <label>Nama Pelanggan:</label>
            <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan', $edit_data->nama_pelanggan ?? '') }}" required>
        </div>

        <div class="form-group">
            <label>Nomor Telepon:</label>
            <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $edit_data->nomor_telepon ?? '') }}" placeholder="Contoh: 081234567890" required>
        </div>

        <div class="form-group">
            <label>Catatan Penanganan Khusus Pakaian:</label>
            <textarea name="catatan_khusus" rows="4" style="width:100%; padding:8px; box-sizing:border-box; border:1px solid #ccc; border-radius:4px;">{{ old('catatan_khusus', $edit_data->catatan_khusus ?? '') }}</textarea>
        </div>

        <button type="submit" class="btn-primary">
            {{ isset($edit_data) ? 'Simpan Perubahan' : 'Simpan Pelanggan' }}
        </button>

        @if(isset($edit_data))
            <a href="{{ route('pelanggan.index') }}" class="btn-danger cancel-link">Batal</a>
        @endif
    </form>
</div>
@endif

<div class="card" style="margin-top:20px;">
    <h3>Tabel Data Pelanggan</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Nomor Telepon</th>
                <th>Catatan Penanganan Khusus</th>
                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse($pelanggan as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->nama_pelanggan }}</td>
                <td>{{ $row->nomor_telepon }}</td>
                <td>{{ $row->catatan_khusus ?: '-' }}</td>

                @if(auth()->user()->role === 'admin')
                <td>
                    <a href="{{ route('pelanggan.edit', $row->id_pelanggan) }}" class="btn-warning">Edit</a>

                    <form action="{{ route('pelanggan.destroy', $row->id_pelanggan) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Hapus</button>
                    </form>
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}" style="text-align:center;">
                    Belum ada data pelanggan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
