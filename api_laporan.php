<?php 
header("Content-Type: application/json");
include 'koneksi.php';

// Ambil semua data invoice, urutkan dari yang terbaru
// Pastikan SELECT * agar kolom diskon & ongkir terbawa
$query = "SELECT * FROM invoice ORDER BY invoice_tanggal DESC";
$data = mysqli_query($koneksi, $query);

$rows = array();
while($r = mysqli_fetch_assoc($data)){
    $rows[] = $r;
}

echo json_encode($rows);
?>