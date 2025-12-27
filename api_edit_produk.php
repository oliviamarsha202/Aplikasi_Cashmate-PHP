<?php 
// 1. Matikan error HTML
error_reporting(0); 
header("Content-Type: application/json");
include 'koneksi.php';

// 2. MATIKAN STRICT MODE (Biar DB gak nolak data kosong)
mysqli_query($koneksi, "SET SESSION sql_mode = ''");

$id         = $_POST['id'];
$kode       = $_POST['kode'];
$nama       = $_POST['nama'];
$kategori   = $_POST['kategori'];
$harga_beli = $_POST['harga_beli'];
$harga_jual = $_POST['harga_jual'];
$stok       = $_POST['stok'];

// Data tambahan pelengkap
$satuan     = "Pcs";
$keterangan = "-";

if(isset($_FILES['foto']['name']) && $_FILES['foto']['name'] != ""){
    $nama_foto = time() . "_" . $_FILES['foto']['name'];
    $folder = "uploads/";
    move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $nama_foto);

    // Update Dengan Foto
    $query = "UPDATE produk SET 
              produk_kode = '$kode',
              produk_nama = '$nama',
              produk_kategori = '$kategori',
              produk_harga_modal = '$harga_beli',
              produk_harga_jual = '$harga_jual',
              produk_stok = '$stok',
              produk_satuan = '$satuan',
              produk_keterangan = '$keterangan',
              produk_foto = '$nama_foto'
              WHERE produk_id = '$id'";
} else {
    // Update Tanpa Ganti Foto
    $query = "UPDATE produk SET 
              produk_kode = '$kode',
              produk_nama = '$nama',
              produk_kategori = '$kategori',
              produk_harga_modal = '$harga_beli',
              produk_harga_jual = '$harga_jual',
              produk_stok = '$stok',
              produk_satuan = '$satuan',
              produk_keterangan = '$keterangan'
              WHERE produk_id = '$id'";
}

if(mysqli_query($koneksi, $query)){
    echo json_encode(['status' => 'sukses']);
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => "DB Error: " . mysqli_error($koneksi)]);
}
?>