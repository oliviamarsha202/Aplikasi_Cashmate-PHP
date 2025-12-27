<?php 
session_start();
// Cek apakah user sudah login?
if($_SESSION['status']!="login"){
	header("location:index.php?pesan=belum_login");
}
?>

<h1>Selamat Datang, Admin!</h1>
<p>Anda berhasil login.</p>
<a href="logout.php">Logout</a>