<?php 
header("Content-Type: application/json");
include 'koneksi.php';

$id_invoice = $_GET['id'];

// Ambil data produk yang dibeli pada invoice tersebut
$query = "SELECT t.*, p.produk_nama 
          FROM transaksi t 
          JOIN produk p ON t.transaksi_produk = p.produk_id 
          WHERE t.transaksi_invoice = '$id_invoice'";

$data = mysqli_query($koneksi, $query);

$rows = array();
while($r = mysqli_fetch_assoc($data)){
    $rows[] = $r;
}

echo json_encode($rows);
?>