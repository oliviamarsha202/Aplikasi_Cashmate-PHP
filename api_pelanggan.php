<?php
error_reporting(0);
header("Content-Type: application/json");
include 'koneksi.php';

// PENTING: Sesuaikan nama kolom saat SELECT (Nama, Alamat)
$query = "SELECT * FROM pelanggan ORDER BY Nama ASC";
$data = mysqli_query($koneksi, $query);

if (!$data) {
    echo json_encode([]);
} else {
    $rows = array();
    while($r = mysqli_fetch_assoc($data)){
        $rows[] = $r;
    }
    echo json_encode($rows);
}
?>