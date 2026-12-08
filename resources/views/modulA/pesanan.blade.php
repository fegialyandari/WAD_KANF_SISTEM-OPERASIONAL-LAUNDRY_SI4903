@extends('layouts.app')

@section('title', 'Data Pesanan')

@section('content')

@php
    $isAdmin = auth()->user()->role === 'admin';
    $selectStyle = 'width:100%;padding:8px;box-sizing:border-box;border:1px solid #ccc;border-radius:4px;';
    $pilihanLayanan = [
        'Reguler' => 'Reguler (Rp 7.000 / Kg)',
        'Express' => 'Express (Rp 11.000 / Kg)',
        'Kilat'   => 'Kilat (Rp 16.000 / Kg)',
    ];
@endphp

<div class="judul">
    <h1>Sistem Operasional Laundry</h1>
    <h3>Data pesanan laundry yang masuk</h3>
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

@if($isAdmin)
<div class="card">
    <h3>{{ isset($editData) ? 'Edit Data Pesanan' : 'Tambah Pesanan Baru' }}</h3>

    <form action="{{ isset($editData) ? route('pesanan.update', $editData->id) : route('pesanan.store') }}" method="POST">
        @csrf

        @if(isset($editData))
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="nama">Nama Lengkap:</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $editData->nama ?? '') }}" placeholder="Nama pemesan" required>
        </div>

        <div class="form-group">
            <label for="whatsapp">No. WhatsApp:</label>
            <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $editData->whatsapp ?? '') }}" placeholder="08xxxxxxxxxx" required>
        </div>

        <div class="form-group">
            <label for="layanan">Layanan:</label>
            <select id="layanan" name="layanan" style="{{ $selectStyle }}" required>
                @foreach($pilihanLayanan as $val => $label)
                    <option value="{{ $val }}" {{ old('layanan', $editData->layanan ?? 'Reguler') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="berat">Berat (Kg):</label>
            <input type="number" id="berat" name="berat" min="1" value="{{ old('berat', $editData->berat ?? '') }}" placeholder="Contoh: 3" required>
        </div>

        <button type="submit" class="btn-primary">
            {{ isset($editData) ? 'Simpan Perubahan' : 'Simpan Pesanan' }}
        </button>

        @if(isset($editData))
            <a href="{{ route('pesanan.index') }}" class="btn-danger cancel-link">Batal</a>
        @endif
    </form>
</div>
@endif

<div class="card" style="margin-top:20px;">
    <h3>Tabel Data Pesanan</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>No. WhatsApp</th>
                <th>Layanan</th>
                <th>Berat</th>
                @if($isAdmin)
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse($pesanan as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->nama }}</td>
                <td>{{ $row->whatsapp }}</td>
                <td>{{ $row->layanan }}</td>
                <td>{{ $row->berat }} Kg</td>

                @if($isAdmin)
                <td>
                    <a href="{{ route('pesanan.edit', $row->id) }}" class="btn-warning">Edit</a>

                    <form action="{{ route('pesanan.destroy', $row->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Hapus</button>
                    </form>
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="{{ $isAdmin ? 6 : 5 }}" style="text-align:center;">
                    Belum ada data pesanan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
