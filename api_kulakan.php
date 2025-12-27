<?php 

error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json");
include 'koneksi.php';

$produk_id  = $_POST['produk_id'];
$jumlah     = $_POST['jumlah'];
$harga_beli = $_POST['harga_beli'];
$kasir_id   = 1; // Default Admin

if(!$produk_id || !$jumlah || !$harga_beli) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Data tidak lengkap']);
    exit;
}

$total_bayar = $jumlah * $harga_beli;
$tanggal = date('Y-m-d H:i:s');
$nomor_nota = time(); 


$query1 = "INSERT INTO invoice_kulak (invoice_nomor, invoice_tanggal, invoice_kasir, invoice_total, invoice_sub_total, invoice_diskon, invoice_pelanggan) 
           VALUES ('$nomor_nota', '$tanggal', '$kasir_id', '$total_bayar', '$total_bayar', 0, '-')";

if(mysqli_query($koneksi, $query1)){
    $invoice_id = mysqli_insert_id($koneksi); 

    // Simpan ke Transaksi Kulak
    $query2 = "INSERT INTO transaksi_kulak (transaksi_invoice, transaksi_produk, transaksi_harga, transaksi_jumlah, transaksi_total) 
               VALUES ('$invoice_id', '$produk_id', '$harga_beli', '$jumlah', '$total_bayar')";
    
    if(!mysqli_query($koneksi, $query2)) {
        echo json_encode(['status' => 'gagal', 'pesan' => 'Gagal Transaksi: ' . mysqli_error($koneksi)]);
        exit;
    }

    // Update Stok Produk
    $query3 = "UPDATE produk SET 
               produk_stok = produk_stok + $jumlah,
               produk_harga_modal = '$harga_beli' 
               WHERE produk_id = '$produk_id'";
    mysqli_query($koneksi, $query3);

    echo json_encode(['status' => 'sukses']);
} else {
    // Tampilkan error SQL yang spesifik
    echo json_encode(['status' => 'gagal', 'pesan' => 'Gagal Invoice: ' . mysqli_error($koneksi)]);
}
?>