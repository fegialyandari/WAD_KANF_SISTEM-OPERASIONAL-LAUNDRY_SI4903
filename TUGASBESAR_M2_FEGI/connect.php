<?php
$connect = mysqli_connect(
    "localhost", "root", "", "laundry_tubes"
);

if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}
?>