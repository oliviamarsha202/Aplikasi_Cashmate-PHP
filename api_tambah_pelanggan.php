<?php 
// 1. Matikan Error HTML
error_reporting(0); 
header("Content-Type: application/json");
include 'koneksi.php';

// 2. Matikan Strict Mode (Biar aman)
mysqli_query($koneksi, "SET SESSION sql_mode = ''");

$nama   = $_POST['nama'];
$hp     = $_POST['hp'];
$alamat = $_POST['alamat'];
$ongkir = $_POST['ongkir'];

// Validasi
if(!$nama) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Nama Pelanggan wajib diisi']);
    exit;
}

// --- PERBAIKAN UTAMA: SESUAIKAN NAMA KOLOM ---
// Sesuai screenshot kamu: Nama, nomor_hp, Alamat, saran_ongkir
$query = "INSERT INTO pelanggan (Nama, nomor_hp, Alamat, saran_ongkir) 
          VALUES ('$nama', '$hp', '$alamat', '$ongkir')";

if(mysqli_query($koneksi, $query)){
    echo json_encode(['status' => 'sukses']);
} else {
    // Kirim pesan error asli database
    echo json_encode(['status' => 'gagal', 'pesan' => "DB Error: " . mysqli_error($koneksi)]);
}
?>