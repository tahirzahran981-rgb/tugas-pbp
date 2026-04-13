<?php 
include 'koneksi.php'; 
$id_resep = $_GET['id'];
$query = "SELECT u.nama_lengkap, r.* FROM resep r JOIN peserta p ON r.id_peserta=p.id_peserta JOIN users u ON p.id_user=u.id_user WHERE r.id_resep='$id_resep'";
$data = mysqli_fetch_assoc(mysqli_query($koneksi, $query));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <style>
        body { background-color: #2c3e50; font-family: sans-serif; padding: 50px; }
        .card { background: white; padding: 30px; width: 400px; margin: auto; border-radius: 10px; }
        input, select, button { width: 100%; padding: 10px; margin: 5px 0; }
        button { background: #f39c12; color: white; border: none; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="text-align:center; color:#e67e22;">Edit Data</h2>
        <form method="POST">
            <label>Nama Chef:</label>
            <input type="text" name="nama" value="<?php echo $data['nama_lengkap']; ?>">
            
            <label>Masakan:</label>
            <input type="text" name="judul" value="<?php echo $data['judul_masakan']; ?>">
            
            <label>Kategori:</label>
            <select name="kategori">
                <option <?php if($data['kategori']=='Main Course') echo 'selected';?>>Main Course</option>
                <option <?php if($data['kategori']=='Dessert') echo 'selected';?>>Dessert</option>
            </select>
            
            <button type="submit" name="update">UPDATE DATA</button>
            <a href="index.php" style="display:block; text-align:center; margin-top:10px;">Batal</a>
        </form>
    </div>
</body>
</html>

<?php
if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $judul = $_POST['judul'];
    $kat = $_POST['kategori'];
    
    // Update Resep
    mysqli_query($koneksi, "UPDATE resep SET judul_masakan='$judul', kategori='$kat' WHERE id_resep='$id_resep'");
    
    // Update Nama User (Butuh Subquery untuk mencari ID User yang tepat)
    $cari = mysqli_query($koneksi, "SELECT id_user FROM peserta WHERE id_peserta = (SELECT id_peserta FROM resep WHERE id_resep='$id_resep')");
    $uid = mysqli_fetch_assoc($cari)['id_user'];
    mysqli_query($koneksi, "UPDATE users SET nama_lengkap='$nama' WHERE id_user='$uid'");
    
    header("Location: index.php");
}
?>
