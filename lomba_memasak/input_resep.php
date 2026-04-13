<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Peserta</title>
    <style>
        body { background-color: #2c3e50; font-family: sans-serif; padding: 50px; }
        .card { background: white; padding: 30px; width: 400px; margin: auto; border-radius: 10px; }
        input, select, textarea, button { width: 100%; padding: 10px; margin: 5px 0; box-sizing: border-box; }
        button { background: #d35400; color: white; border: none; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="text-align:center; color:#d35400;">Registrasi Chef</h2>
        <form method="POST">
            <label>Nama Lengkap Chef:</label>
            <input type="text" name="nama" required>
            
            <label>Asal Daerah:</label>
            <input type="text" name="asal" required>

            <label>Nama Masakan:</label>
            <input type="text" name="judul" required>
            
            <label>Kategori:</label>
            <select name="kategori">
                <option>Main Course</option>
                <option>Dessert</option>
                <option>Appetizer</option>
            </select>
            
            <label>Deskripsi Masakan:</label>
            <textarea name="deskripsi"></textarea>
            
            <button type="submit" name="simpan">DAFTARKAN</button>
            <a href="index.php" style="display:block; text-align:center; margin-top:10px;">Batal</a>
        </form>
    </div>
</body>
</html>

<?php
if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $asal = $_POST['asal'];
    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $desc = $_POST['deskripsi'];

    // 1. Buat User Baru
    mysqli_query($koneksi, "INSERT INTO users (username, role, nama_lengkap) VALUES ('$nama', 'peserta', '$nama')");
    $id_user_baru = mysqli_insert_id($koneksi); // Ambil ID user yang barusan dibuat

    // 2. Buat Peserta Baru
    mysqli_query($koneksi, "INSERT INTO peserta (id_user, asal_daerah) VALUES ('$id_user_baru', '$asal')");
    $id_peserta_baru = mysqli_insert_id($koneksi); // Ambil ID peserta baru

    // 3. Masukkan Resep
    mysqli_query($koneksi, "INSERT INTO resep (id_peserta, judul_masakan, kategori, deskripsi) VALUES ('$id_peserta_baru', '$judul', '$kategori', '$desc')");

    header("Location: index.php");
}
?>
