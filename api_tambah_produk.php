<?php 
// 1. Matikan laporan error HTML
error_reporting(0); 
header("Content-Type: application/json");
include 'koneksi.php';

// --- JURUS SAKTI: MATIKAN STRICT MODE DATABASE ---
// Ini akan memaksa database menerima data meskipun ada kolom yang kurang (otomatis diisi kosong)
mysqli_query($koneksi, "SET SESSION sql_mode = ''");

$kode       = $_POST['kode'];
$nama       = $_POST['nama'];
$kategori   = $_POST['kategori'];
$harga_beli = $_POST['harga_beli'];
$harga_jual = $_POST['harga_jual'];
$stok       = $_POST['stok'];

// Data tambahan (Just in case)
$satuan     = "Pcs"; 
$keterangan = "-";

// Validasi dasar
if(!$kode || !$nama || !$kategori) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Data Nama/Kategori/Kode masih kosong']);
    exit;
}

// Cek duplikat kode
$cek = mysqli_query($koneksi, "SELECT * FROM produk WHERE produk_kode = '$kode'");
if(mysqli_num_rows($cek) > 0){
    echo json_encode(['status' => 'gagal', 'pesan' => "Kode Barang '$kode' sudah dipakai!"]);
    exit;
}

// Upload Foto
$nama_foto = "";
if(isset($_FILES['foto']['name']) && $_FILES['foto']['name'] != ""){
    $nama_foto = time() . "_" . $_FILES['foto']['name'];
    $folder = "uploads/";
    if(!is_dir($folder)) mkdir($folder, 0777, true);
    move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $nama_foto);
}

// Query Insert
$query = "INSERT INTO produk 
(produk_kode, produk_nama, produk_kategori, produk_harga_modal, produk_harga_jual, produk_stok, produk_satuan, produk_keterangan, produk_foto) 
VALUES 
('$kode', '$nama', '$kategori', '$harga_beli', '$harga_jual', '$stok', '$satuan', '$keterangan', '$nama_foto')";

// Eksekusi
if(mysqli_query($koneksi, $query)){
    echo json_encode(['status' => 'sukses']);
} else {
    // Kalau masih gagal, kirim pesan error lengkap
    echo json_encode(['status' => 'gagal', 'pesan' => "DB Error: " . mysqli_error($koneksi)]);
}
?>