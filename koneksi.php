<?php 
// File: koneksi.php
$koneksi = mysqli_connect("localhost", "root", "" ,"db_kasir");
 
// Cek koneksi, jika gagal matikan program
if (mysqli_connect_errno()){
	echo "Koneksi database gagal : " . mysqli_connect_error();
}
?>