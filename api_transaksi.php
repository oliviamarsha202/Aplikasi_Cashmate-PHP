<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");
include 'koneksi.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

$total_bayar = $data['total_bayar'];
$items       = $data['items'];
$diskon      = isset($data['diskon']) ? $data['diskon'] : 0;
$ongkir      = isset($data['ongkir']) ? $data['ongkir'] : 0; // TERIMA ONGKIR
$tipe        = isset($data['tipe']) ? $data['tipe'] : 'Offline'; // TERIMA TIPE
$pelanggan   = isset($data['pelanggan_nama']) ? $data['pelanggan_nama'] : 'Umum';
$kasir_id    = 1; 

// RUMUS BARU: Total = Belanja - Diskon + Ongkir
$total_bersih = ($total_bayar - $diskon) + $ongkir;

$tanggal = date('Y-m-d H:i:s');
$nomor_nota = time(); 

$query_invoice = "INSERT INTO invoice (invoice_nomor, invoice_tanggal, invoice_pelanggan, invoice_kasir, invoice_sub_total, invoice_diskon, invoice_ongkir, invoice_tipe, invoice_total, invoice_note) 
                  VALUES ('$nomor_nota', '$tanggal', '$pelanggan', '$kasir_id', '$total_bayar', '$diskon', '$ongkir', '$tipe', '$total_bersih', '-')";

if(mysqli_query($koneksi, $query_invoice)){
    $invoice_id = mysqli_insert_id($koneksi); 
    foreach($items as $item){
        $produk_id = $item['produk_id'];
        $harga     = $item['harga'];
        $qty       = $item['qty'];
        $subtotal  = $harga * $qty;
        mysqli_query($koneksi, "INSERT INTO transaksi (transaksi_invoice, transaksi_produk, transaksi_jumlah, transaksi_harga, transaksi_total) VALUES ('$invoice_id', '$produk_id', '$qty', '$harga', '$subtotal')");
        mysqli_query($koneksi, "UPDATE produk SET produk_stok = produk_stok - $qty WHERE produk_id = '$produk_id'");
    }
    echo json_encode(['status' => 'sukses']);
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => mysqli_error($koneksi)]);
}
?>