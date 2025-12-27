<?php 
header("Content-Type: application/json");
include 'koneksi.php';

// KITA GUNAKAN SELECT * AGAR KOLOM 'level' IKUT TERAMBIL
$query = "SELECT * FROM user ORDER BY user_nama ASC";
$data = mysqli_query($koneksi, $query);

$rows = array();
while($r = mysqli_fetch_assoc($data)){
    $rows[] = $r;
}

echo json_encode($rows);
?>