<?php 
header("Content-Type: application/json");
include 'koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = "SELECT * FROM user WHERE user_username='$username' AND user_password='$password'";
$result = mysqli_query($koneksi, $query);
$cek = mysqli_num_rows($result);

if($cek > 0){
    $data = mysqli_fetch_assoc($result);
    
    // Pastikan level tidak kosong/null. Kalau kosong, anggap 'kasir'.
    $level_user = !empty($data['level']) ? $data['level'] : 'kasir';

    echo json_encode([
        'status' => 'sukses',
        'data' => [
            'user_nama' => $data['user_nama'],
            'user_username' => $data['user_username'],
            'level' => $level_user
        ]
    ]);
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Username atau Password salah']);
}
?>