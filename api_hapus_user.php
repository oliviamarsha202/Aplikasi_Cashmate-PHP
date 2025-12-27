<?php 
header("Content-Type: application/json");
include 'koneksi.php';

$id = $_POST['id'];

if(!$id) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'ID User tidak ditemukan']);
    exit;
}

// Cek dulu, jangan sampai menghapus user dengan ID 1 (Biasanya Admin Utama)
// Atau bisa dicek lewat logic Flutter, tapi di PHP lebih aman
if($id == '1') {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Admin Utama tidak boleh dihapus!']);
    exit;
}

$query = "DELETE FROM user WHERE user_id = '$id'";

if(mysqli_query($koneksi, $query)){
    echo json_encode(['status' => 'sukses']);
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => mysqli_error($koneksi)]);
}
?>