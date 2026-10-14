<?php
include_once __DIR__ . '/connect.php';

//create
if (isset($_POST['create'])) {
    $namaBahan = $_POST['nama_bahan'];
    $jenisBahan = $_POST['jenis_bahan'];
    $stok = $_POST['stok'];
    $satuanStok = $_POST['satuan_stok'];

    $query = "INSERT INTO bahan_pembersih (nama_bahan, jenis_bahan, stok, satuan_stok) VALUES ('$namaBahan', '$jenisBahan', '$stok', '$satuanStok')";
    mysqli_query($connect, $query);

    header("Location: bahan.php");
    exit();
}

//update
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $namaBahan = $_POST['nama_bahan'];
    $jenisBahan = $_POST['jenis_bahan'];
    $stok = $_POST['stok'];
    $satuanStok = $_POST['satuan_stok'];

    $query = "UPDATE bahan_pembersih SET nama_bahan='$namaBahan', jenis_bahan='$jenisBahan', stok='$stok', satuan_stok='$satuanStok'
        where id=$id";
    mysqli_query($connect, $query);

    header("Location: bahan.php");
    exit();
}

//delete
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    $delete_query = "DELETE FROM bahan_pembersih WHERE id=$id";
    mysqli_query($connect, $delete_query);
    
    header("Location: bahan.php");
}

mysqli_close($connect);
?>