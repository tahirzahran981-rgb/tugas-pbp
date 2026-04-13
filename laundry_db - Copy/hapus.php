<?php
include 'koneksi.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // 1. Hapus detailnya dulu (karena foreign key)
    mysqli_query($koneksi, "DELETE FROM detail_pesanan WHERE id_pesanan = '$id'");

    // 2. Baru hapus header pesanannya
    $hapus = mysqli_query($koneksi, "DELETE FROM pesanan WHERE id_pesanan = '$id'");

    if($hapus){
        echo "<script>alert('Data berhasil dihapus'); window.location.href='index.php';</script>";
    } else {
        echo "Gagal hapus";
    }
}
?>