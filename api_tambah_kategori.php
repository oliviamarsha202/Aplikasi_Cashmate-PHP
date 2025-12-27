<?php 
header("Content-Type: application/json");
include 'koneksi.php';

// Terima data dari HP
$nama_kategori = $_POST['nama_kategori'];

// Validasi sederhana
if(!$nama_kategori) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Nama kategori tidak boleh kosong']);
    exit;
}

// Simpan ke tabel kategori
// Sesuai struktur database kamu: kolomnya 'kategori'
$query = "INSERT INTO kategori (kategori) VALUES ('$nama_kategori')";

if(mysqli_query($koneksi, $query)){
    echo json_encode(['status' => 'sukses']);
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => mysqli_error($koneksi)]);
}
?>