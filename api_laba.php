<?php 
header("Content-Type: application/json");
include 'koneksi.php';

// Kita gabungkan 3 tabel: Transaksi (Jual), Produk (Modal), Invoice (Tanggal)
$query = "SELECT 
            i.invoice_tanggal,
            p.produk_nama,
            t.transaksi_jumlah,
            t.transaksi_harga as harga_jual,
            p.produk_harga_modal as harga_modal,
            -- Hitung Laba per item: (Jual - Modal) * Jumlah
            ((t.transaksi_harga - p.produk_harga_modal) * t.transaksi_jumlah) as laba_bersih
          FROM transaksi t
          JOIN produk p ON t.transaksi_produk = p.produk_id
          JOIN invoice i ON t.transaksi_invoice = i.invoice_id
          ORDER BY i.invoice_tanggal DESC";

$data = mysqli_query($koneksi, $query);

$rows = array();
while($r = mysqli_fetch_assoc($data)){
    $rows[] = $r;
}

echo json_encode($rows);
?>