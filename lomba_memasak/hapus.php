<?php
include 'koneksi.php';

// Cek apakah ada ID yang dikirim
if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Hapus data resep
    // (Karena kita pakai 'ON DELETE CASCADE' di database, data penilaian juga otomatis terhapus)
    $hapus = mysqli_query($koneksi, "DELETE FROM resep WHERE id_resep='$id'");

    if($hapus){
        echo "<script>alert('Data berhasil dihapus!'); window.location='index.php';</script>";
    } else {
        echo "Gagal menghapus: " . mysqli_error($koneksi);
    }
} else {
    // Jika tidak ada ID, balik ke index
    header("Location: index.php");
}
?>