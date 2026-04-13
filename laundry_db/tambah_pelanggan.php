<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pelanggan Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5" style="max-width: 500px;">
    <h3>Registrasi Pelanggan Baru</h3>
    <form action="" method="post">
        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required placeholder="Contoh: Budi Santoso">
        </div>
        <div class="mb-3">
            <label>Nomor HP (WA)</label>
            <input type="text" name="hp" class="form-control" required placeholder="Contoh: 08123456789">
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required placeholder="Alamat lengkap..."></textarea>
        </div>
        <button type="submit" name="simpan" class="btn btn-success">Simpan Data Pelanggan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>

    <?php
    if(isset($_POST['simpan'])){
        $nama   = $_POST['nama'];
        $hp     = $_POST['hp'];
        $alamat = $_POST['alamat'];

        $query = "INSERT INTO pelanggan (nama_pelanggan, no_hp, alamat) VALUES ('$nama', '$hp', '$alamat')";
        
        if(mysqli_query($koneksi, $query)){
            echo "<script>
                    alert('Pelanggan berhasil ditambahkan!');
                    window.location.href='tambah_pesanan.php'; 
                  </script>";
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    }
    ?>
</div>
</body>
</html>