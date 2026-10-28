
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Operasional Laundry - Stok Bahan</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <header>
        <div class="container header-content">
            <nav>
                <a href="{{ route('bahan.index') }}" class="active">
                    Daftar Bahan
                </a>
                <a href="{{ route('supplier.index') }}">
                    Daftar Supplier
                </a>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="judul">
            <h1>Sistem Operasional Laundry</h1>
            <h3>Data pengelolaan stok bahan selama operasional laundry</h3>
        </div>

        <div class="card">
            <h3>
                {{ isset($edit_data) ? 'Edit Bahan Pembersih' : 'Tambah Bahan Pembersih Baru' }}
            </h3>

            <form
                action="{{ isset($edit_data)
                    ? route('bahan.update', $edit_data->id)
                    : route('bahan.store') }}"
                method="POST"
            >
                @csrf

                @if(isset($edit_data))
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label>Nama Bahan:</label>
                    <input type="text" name="nama_bahan"
                        value="{{ old('nama_bahan', $edit_data->nama_bahan ?? '') }}"
                        required>
                </div>

                <div class="form-group">
                    <label>Jenis Bahan (Deterjen/Pewangi/Pelembut):</label>
                    <input type="text" name="jenis_bahan"
                        value="{{ old('jenis_bahan', $edit_data->jenis_bahan ?? '') }}"
                        required>
                </div>

                <div class="form-group">
                    <label>Stok:</label>
                    <input type="number" name="stok"
                        value="{{ old('stok', $edit_data->stok ?? '') }}"
                        required>
                </div>

                <div class="form-group">
                    <label>Satuan Stok (ml/kg/botol):</label>
                    <input type="text" name="satuan_stok"
                        value="{{ old('satuan_stok', $edit_data->satuan_stok ?? '') }}"
                        required>
                </div>

                @if(isset($edit_data))
                    <button type="submit" class="btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('bahan.index') }}" class="btn-danger"
                        style="text-decoration:none; padding:10px 15px; display:inline-block;">
                        Batal
                    </a>
                @else
                    <button type="submit" class="btn-primary">
                        Simpan Bahan
                    </button>
                @endif
            </form>
        </div>

        <div class="card" style="margin-top:20px;">
            <h3>Tabel Stok Bahan Pembersih</h3>

            @if($errors->any())
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Bahan</th>
                        <th>Jenis</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Aksi</th>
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
                            <td>
                                <a href="{{ route('bahan.edit', $row->id) }}"
                                    class="btn-warning">Edit</a>

                                <form action="{{ route('bahan.destroy', $row->id) }}"
                                    method="POST" style="display:inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;">
                                Belum ada data bahan pembersih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
