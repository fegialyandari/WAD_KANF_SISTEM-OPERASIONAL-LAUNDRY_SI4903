@extends('layouts.app')

@section('title', 'Mesin dan Peralatan')

@section('content')

@php
    $isAdmin = auth()->user()->role === 'admin';
    $selectStyle = 'width:100%;padding:8px;box-sizing:border-box;border:1px solid #ccc;border-radius:4px;';
@endphp

<div class="judul">
    <h1>Sistem Operasional Laundry</h1>
    <h3>Pengelolaan inventaris mesin cuci dan pengering</h3>
</div>

@if(session('success'))
    <div class="card" style="margin-bottom:20px;">
        <p>{{ session('success') }}</p>
    </div>
@endif

@if($errors->any())
    <div class="card" style="margin-bottom:20px;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if($isAdmin)
<div class="card">
    <h3>{{ isset($edit_data) ? 'Edit Mesin' : 'Tambah Mesin Baru' }}</h3>

    <form action="{{ isset($edit_data) ? route('mesincuci.update', $edit_data->id) : route('mesincuci.store') }}" method="POST">
        @csrf

        @if(isset($edit_data))
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="nama_mc001">Nama Mesin:</label>
            <input type="text" id="nama_mc001" name="nama_mc001"
                   value="{{ old('nama_mc001', $edit_data->nama_mc001 ?? '') }}"
                   placeholder="Contoh: Mesin Cuci 01" required>
        </div>

        <div class="form-group">
            <label for="jenis">Jenis:</label>
            <select id="jenis" name="jenis" style="{{ $selectStyle }}" required>
                @foreach(['Mesin Cuci', 'Pengering'] as $opsi)
                    <option value="{{ $opsi }}"
                        {{ old('jenis', $edit_data->jenis ?? 'Mesin Cuci') === $opsi ? 'selected' : '' }}>
                        {{ $opsi }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="merek">Merek:</label>
            <input type="text" id="merek" name="merek"
                   value="{{ old('merek', $edit_data->merek ?? '') }}"
                   placeholder="Contoh: LG, Samsung, Panasonic" required>
        </div>

        <div class="form-group">
            <label for="kapasitas_kg">Kapasitas (kg):</label>
            <input type="number" id="kapasitas_kg" name="kapasitas_kg" min="1" step="1"
                   value="{{ old('kapasitas_kg', $edit_data->kapasitas_kg ?? '') }}" required>
        </div>

        <div class="form-group">
            <label for="status_operasional">Status Operasional:</label>
            <select id="status_operasional" name="status_operasional" style="{{ $selectStyle }}" required>
                @foreach(['Aktif', 'Maintenance'] as $opsi)
                    <option value="{{ $opsi }}"
                        {{ old('status_operasional', $edit_data->status_operasional ?? 'Aktif') === $opsi ? 'selected' : '' }}>
                        {{ $opsi }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn-primary">
            {{ isset($edit_data) ? 'Simpan Perubahan' : 'Simpan Mesin' }}
        </button>

        @if(isset($edit_data))
            <a href="{{ route('mesincuci.index') }}" class="btn-danger cancel-link">Batal</a>
        @endif
    </form>
</div>
@endif

<div class="card" style="margin-top:20px;">
    <h3>Daftar Mesin dan Peralatan</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Mesin</th>
                <th>Nama Mesin</th>
                <th>Jenis</th>
                <th>Merek</th>
                <th>Kapasitas</th>
                <th>Status Operasional</th>
                @if($isAdmin)
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse($mesincuci as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->id }}</td>
                <td>{{ $row->nama_mc001 }}</td>
                <td>{{ $row->jenis }}</td>
                <td>{{ $row->merek ?: '-' }}</td>
                <td>{{ $row->kapasitas_kg }} kg</td>
                <td>{{ $row->status_operasional }}</td>

                @if($isAdmin)
                <td>
                    <a href="{{ route('mesincuci.edit', $row->id) }}" class="btn-warning">Edit</a>

                    <form action="{{ route('mesincuci.destroy', $row->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Hapus</button>
                    </form>
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="{{ $isAdmin ? 8 : 7 }}" style="text-align:center;">
                    Belum ada data mesin.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection