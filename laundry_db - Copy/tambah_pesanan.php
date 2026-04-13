<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pesanan Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Buat Pesanan Baru</h3>
    <form action="" method="post">
        <div class="mb-3">
            <label>Pilih Pelanggan</label>
            <select name="id_pelanggan" class="form-control" required>
                <option value="">-- Pilih Pelanggan --</option>
                <?php
                // Ambil data pelanggan untuk dropdown
                $pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
                while($p = mysqli_fetch_assoc($pelanggan)){
                    echo "<option value='$p[id_pelanggan]'>$p[nama_pelanggan]</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Tanggal Masuk</label>
            <input type="date" name="tgl_masuk" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
        </div>
        <button type="submit" name="buat_nota" class="btn btn-primary">Buat Nota</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>

    <?php
    if(isset($_POST['buat_nota'])){
        $id_pel = $_POST['id_pelanggan'];
        $tgl    = $_POST['tgl_masuk'];
        
        // Status default 'Baru', Total bayar 0 dulu
        $query = "INSERT INTO pesanan (id_pelanggan, tgl_masuk, status, total_bayar) 
                  VALUES ('$id_pel', '$tgl', 'Baru', 0)";
        
        if(mysqli_query($koneksi, $query)){
            // Ambil ID pesanan yang barusan dibuat
            $id_baru = mysqli_insert_id($koneksi);
            // Langsung arahkan ke halaman detail untuk isi item cucian
            header("Location: detail.php?id=$id_baru");
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    }
    ?>
</div>
</body>
</html>