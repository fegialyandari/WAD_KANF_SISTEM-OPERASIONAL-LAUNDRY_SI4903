
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Operasional Laundry - Supplier</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <header>
        <div class="container header-content">
            <nav>
                <a href="{{ route('bahan.index') }}">Daftar Bahan</a>
                <a href="{{ route('supplier.index') }}" class="active">
                    Daftar Supplier
                </a>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="judul">
            <h1>Sistem Operasional Laundry</h1>
            <h3>Data Pengelolaan Supplier Deterjen</h3>
        </div>

        @if (session('success'))
            <div class="card">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="card">
                <p>Data gagal diproses:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <h2>
                {{ isset($editData) ? 'Edit Data Supplier' : 'Tambah Data Supplier' }}
            </h2>

            <form
                action="{{ isset($editData) ? route('supplier.update', $editData->id) : route('supplier.store') }}"
                method="POST"
            >
                @csrf

                @if (isset($editData))
                    @method('PUT')
                @endif

                <p>
                    <label for="nama_supplier">Nama Supplier:</label><br>
                    <input
                        type="text"
                        id="nama_supplier"
                        name="nama_supplier"
                        value="{{ old('nama_supplier', isset($editData) ? $editData->nama_supplier : '') }}"
                        required
                    >
                </p>

                <p>
                    <label for="alamat">Alamat:</label><br>
                    <input
                        type="text"
                        id="alamat"
                        name="alamat"
                        value="{{ old('alamat', isset($editData) ? $editData->alamat : '') }}"
                        required
                    >
                </p>

                <p>
                    <label for="no_telp">No. Telp:</label><br>
                    <input
                        type="text"
                        id="no_telp"
                        name="no_telp"
                        value="{{ old('no_telp', isset($editData) ? $editData->no_telp : '') }}"
                        required
                    >
                </p>

                <p>
                    <label for="nama_produk">Nama Produk:</label><br>
                    <input
                        type="text"
                        id="nama_produk"
                        name="nama_produk"
                        value="{{ old('nama_produk', isset($editData) ? $editData->nama_produk : '') }}"
                        required
                    >
                </p>

                <button type="submit">
                    {{ isset($editData) ? 'Simpan Perubahan' : 'Tambah Supplier' }}
                </button>

                @if (isset($editData))
                    <a href="{{ route('supplier.index') }}">Batal</a>
                @endif
            </form>
        </div>

        <div class="card" style="margin-top: 20px;">
            <h2>Data Supplier Deterjen</h2>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Supplier</th>
                        <th>Alamat</th>
                        <th>No. Telp</th>
                        <th>Nama Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($supplier as $index => $data)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $data->nama_supplier }}</td>
                            <td>{{ $data->alamat }}</td>
                            <td>{{ $data->no_telp }}</td>
                            <td>{{ $data->nama_produk }}</td>
                            <td>
                                <a href="{{ route('supplier.edit', $data->id) }}">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('supplier.destroy', $data->id) }}"
                                    method="POST"
                                    style="display: inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus data supplier ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada data supplier.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
