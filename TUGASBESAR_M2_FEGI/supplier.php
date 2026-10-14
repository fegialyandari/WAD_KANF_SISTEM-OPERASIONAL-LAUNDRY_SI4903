<!doctype html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sistem Operasional Laundry</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header>
            <div class= "container header-content">
                <nav>
                    <a href="bahan.php">Daftar Bahan</a>
                    <a href="supplier.php" class="active">Daftar Supplier</a>
                </nav>
            </div>
        </header>

        <main class="container">
            <div class="judul">
                <h1>Sistem Operasional Laundry</h1>
                <h3>Data Pengelolaan Supplier Deterjen</h3>
            </div>
            
            <?php
                $merkBahan = [
                    ["Daia", "Bubuk"],
                    ["Soklin", "Cair"],
                    ["Ekonomi", "Cream"]
                ];

                $supplier = [
                    ["CV. Jaya", "Jl. Bojongsoang 10", "08511111111", "Daia"],
                    ["PT. Maju Mundur", "Jl. Mengger Hilir", "085111111222", "Soklin"],
                    ["CV. Kitabisa", "Jl. PGA 10", "085111123232", "Downy"]
                ];

            ?>

            <div class="merek-bahan">
                <h2>Data Merk Bahan Pembersih</h2>
                <table border="1" cellpadding="10" cellspacing="0">
                    <tr>
                        <th>No</th>
                        <th>Nama Merk</th>
                        <th>Jenis Bahan</th>
                    </tr>

                    <?php
                        $no = 1;
                        foreach ($merkBahan as $data) { //ambil data
                            echo "<tr>";
                            echo "<td>$no</td>";
                            echo "<td>$data[0]</td>";
                            echo "<td>$data[1]</td>";
                            echo "</tr>";
                            $no++; //nambah nomor
                        }
                    ?>
                </table>
            </div>

            <div class="supplier-deterjen">
                <h2>Data Supplier Deterjen</h2>
                <!-- cellpadding=jarak isi dgn garis sel, cellspacing=jarak antar sel -->
                <table border="1" cellpadding="10" cellspacing="0">
                    <tr>
                        <th>No</th>
                        <th>Nama Supplier</th>
                        <th>Alamat</th>
                        <th>No. Telp</th>
                        <th>Nama Produk</th>
                    </tr>

                    <?php
                        $no = 1;
                        foreach ($supplier as $data) {
                            echo "<tr>";
                            echo "<td>$no</td>";
                            echo "<td>$data[0]</td>";
                            echo "<td>$data[1]</td>";
                            echo "<td>$data[2]</td>";
                            echo "<td>$data[3]</td>";
                            echo "</tr>";
                            $no++;
                        }
                    ?>
                </table>
            </div>
        </main>
    </body>
</html>