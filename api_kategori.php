<?php 
error_reporting(0);
header("Content-Type: application/json");
include 'koneksi.php';

// Pastikan 'kategori' huruf kecil
$query = "SELECT * FROM kategori ORDER BY kategori ASC";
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