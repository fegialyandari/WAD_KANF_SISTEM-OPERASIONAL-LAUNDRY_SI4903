<?php
include_once __DIR__ . '/connect.php';
$is_edit = false;
$edit_data = [
    'id' => '',
    'nama_bahan' => '',
    'jenis_bahan' => '',
    'stok' => '',
    'satuan_stok' => ''
];

if (isset($_GET['edit'])) {
    $is_edit = true;
    $id_edit = $_GET['edit'];
    $query_edit = mysqli_query($connect, "SELECT * FROM bahan_pembersih WHERE id = $id_edit");
    
    if ($query_edit && mysqli_num_rows($query_edit) > 0) {
        $edit_data = mysqli_fetch_assoc($query_edit);
    }
}

$result = mysqli_query($connect, "SELECT * FROM bahan_pembersih");
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sistem Operasional Laundry - Stok Bahan</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header>
            <div class="container header-content">
                <nav>
                    <a href="bahan.php" class="active">Daftar Bahan</a>
                    <a href="supplier.php">Daftar Supplier</a>
                </nav>
            </div>
        </header>

        <main class="container">
            <div class="judul">
                <h1>Sistem Operasional Laundry</h1>
                <h3>Data pengelolaan stok bahan selama operasional laundry</h3>
            </div>

            <!-- Formnya-->
            <div class="card">
                <h3><?= $is_edit ? 'Edit Bahan Pembersih' : 'Tambah Bahan Pembersih Baru'; ?></h3>
                <form action="proses.php" method="POST">
                    
                    <?php if ($is_edit): ?>
                        <input type="hidden" name="id" value="<?= $edit_data['id']; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label>Nama Bahan:</label>
                        <input type="text" name="nama_bahan" value="<?= htmlspecialchars($edit_data['nama_bahan']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis Bahan (Deterjen/Pewangi/Pelembut):</label>
                        <input type="text" name="jenis_bahan" value="<?= htmlspecialchars($edit_data['jenis_bahan']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Stok:</label>
                        <input type="number" name="stok" value="<?= htmlspecialchars($edit_data['stok']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Satuan Stok (ml/kg/botol):</label>
                        <input type="text" name="satuan_stok" value="<?= htmlspecialchars($edit_data['satuan_stok']); ?>" required>
                    </div>

                    <!-- Tombolnya  -->
                    <?php if ($is_edit): ?>
                        <button type="submit" name="update" class="btn-primary">Simpan Perubahan</button>
                        <a href="bahan.php" class="btn-danger" style="text-decoration:none; padding: 10px 15px; display:inline-block;">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="create" class="btn-primary">Simpan Bahan</button>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Tabel Daftar Bahan -->
            <div class="card" style="margin-top: 20px;">
                <h3>Tabel Stok Bahan Pembersih</h3>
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
                        <?php 
                        $no = 1; 
                        if ($result && mysqli_num_rows($result) > 0) :
                            while ($row = mysqli_fetch_assoc($result)) : 
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama_bahan']); ?></td>
                            <td><?= htmlspecialchars($row['jenis_bahan']); ?></td>
                            <td><?= htmlspecialchars($row['stok']); ?></td>
                            <td><?= htmlspecialchars($row['satuan_stok']); ?></td>
                            <td>
                                <a href="bahan.php?edit=<?= $row['id']; ?>" class="btn-warning">Edit</a>
                                <a href="proses.php?hapus=<?= $row['id']; ?>" class="btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">Belum ada data bahan pembersih.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </body>
</html>