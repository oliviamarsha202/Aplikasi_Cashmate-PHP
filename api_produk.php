<?php 
header("Content-Type: application/json");
include 'koneksi.php';

// Ambil semua data produk dari database
$data = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY produk_nama ASC");

$rows = array();
while($r = mysqli_fetch_assoc($data)){
    $rows[] = $r;
}

// Kirim ke HP dalam bentuk JSON
echo json_encode($rows);
?>