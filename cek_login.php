<?php 
// 1. Mengaktifkan session php (agar user 'diingat' sistem)
session_start();
 
// 2. Menghubungkan dengan koneksi
include 'koneksi.php';
 
// 3. Menangkap data yang dikirim dari form
$username = $_POST['username'];
$password = md5($_POST['password']); // Password diubah jadi MD5 agar cocok dengan database
 
// 4. Seleksi data user dengan username dan password yang sesuai
$data = mysqli_query($koneksi,"select * from user where user_username='$username' and user_password='$password'");
 
// 5. Menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($data);
 
if($cek > 0){
    // Jika Benar:
	$_SESSION['username'] = $username;
	$_SESSION['status'] = "login";
    // Alihkan ke halaman dashboard (nanti kita buat)
	header("location:dashboard.php");
}else{
    // Jika Salah:
    // Alihkan kembali ke login dengan pesan gagal
	header("location:index.php?pesan=gagal");
}
?>