<?php 
header("Content-Type: application/json");
include 'koneksi.php';

$nama     = $_POST['nama'];
$username = $_POST['username'];
$password = md5($_POST['password']);
$level    = $_POST['level']; // <-- TERIMA DATA LEVEL

if(!$nama || !$username || !$_POST['password'] || !$level) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Semua data wajib diisi']);
    exit;
}

// Simpan Level ke Database
$query = "INSERT INTO user (user_nama, user_username, user_password, user_foto, level) VALUES ('$nama', '$username', '$password', '', '$level')";

if(mysqli_query($koneksi, $query)){
    echo json_encode(['status' => 'sukses']);
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => mysqli_error($koneksi)]);
}
?>