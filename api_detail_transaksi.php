<?php 
header("Content-Type: application/json");
include 'koneksi.php';

$invoice_id = $_GET['id']; // Kita ambil ID dari alamat URL

// Teknik JOIN: Menggabungkan tabel Transaksi dan Produk
// Supaya kita bisa dapat 'produk_nama' dan 'produk_foto'
$query = "SELECT t.*, p.produk_nama, p.produk_foto 
          FROM transaksi t 
          JOIN produk p ON t.transaksi_produk = p.produk_id 
          WHERE t.transaksi_invoice = '$invoice_id'";

$data = mysqli_query($koneksi, $query);

$rows = array();
while($r = mysqli_fetch_assoc($data)){
    $rows[] = $r;
}

echo json_encode($rows);
?>