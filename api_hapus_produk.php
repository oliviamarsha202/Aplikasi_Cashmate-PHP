<?php 
header("Content-Type: application/json");
include 'koneksi.php';

$id = $_POST['id'];

if(!$id) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'ID Produk kosong']);
    exit;
}

// Perintah Hapus (DELETE)
$query = "DELETE FROM produk WHERE produk_id = '$id'";

if(mysqli_query($koneksi, $query)){
    echo json_encode(['status' => 'sukses']);
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => mysqli_error($koneksi)]);
}
?>