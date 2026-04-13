<?php 
include 'koneksi.php'; 

// PROSES TAMBAH DATA (Jika tombol Simpan ditekan)
if(isset($_POST['simpan'])){
    $nama   = $_POST['nama'];
    $satuan = $_POST['satuan'];
    $harga  = $_POST['harga'];

    $query = "INSERT INTO layanan (nama_layanan, satuan, harga) VALUES ('$nama', '$satuan', '$harga')";
    
    if(mysqli_query($koneksi, $query)){
        echo "<script>alert('Berhasil menambah layanan baru!');</script>";
    }
}

// PROSES HAPUS DATA (Jika tombol Hapus ditekan)
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM layanan WHERE id_layanan = '$id'");
    echo "<script>window.location.href='tambah_layanan.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Layanan Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background: #e0eafc; 
            background: linear-gradient(to right, #cfdef3, #e0eafc); 
            min-height: 100vh;
            padding: 20px;
        }
        .card-glass {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        }
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; border: none;
        }
        .btn-gradient:hover { color: white; opacity: 0.9; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card card-glass p-4">
                    <h4 class="mb-4 fw-bold text-primary"><i class="bi bi-plus-circle"></i> Tambah Menu</h4>
                    <form action="" method="post">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Nama Layanan</label>
                            <input type="text" name="nama" class="form-control" placeholder="Cth: Cuci Boneka Besar" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Satuan Hitung</label>
                            <select name="satuan" class="form-select">
                                <option value="Kg">Per Kilogram (Kg)</option>
                                <option value="Pcs">Per Potong (Pcs)</option>
                                <option value="Meter">Per Meter</option>
                                <option value="Set">Per Set</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" placeholder="Cth: 15000" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" name="simpan" class="btn btn-gradient rounded-pill">Simpan Data</button>
                            <a href="index.php" class="btn btn-light rounded-pill text-muted">Kembali ke Dashboard</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card card-glass p-4">
                    <h4 class="mb-4 fw-bold text-dark"><i class="bi bi-tags-fill text-warning"></i> Daftar Harga Saat Ini</h4>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Layanan</th>
                                    <th>Satuan</th>
                                    <th>Harga</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $tampil = mysqli_query($koneksi, "SELECT * FROM layanan ORDER BY id_layanan DESC");
                                while($data = mysqli_fetch_assoc($tampil)){
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td class="fw-bold"><?php echo $data['nama_layanan']; ?></td>
                                    <td><span class="badge bg-info text-dark"><?php echo $data['satuan']; ?></span></td>
                                    <td>Rp. <?php echo number_format($data['harga']); ?></td>
                                    <td>
                                        <a href="tambah_layanan.php?hapus=<?php echo $data['id_layanan']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus layanan ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>