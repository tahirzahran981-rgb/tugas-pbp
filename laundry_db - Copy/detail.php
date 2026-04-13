<?php 
include 'koneksi.php'; 
$id_pesanan = $_GET['id']; // Ambil ID dari URL

// --- LOGIKA UTAMA (Taruh di atas agar diproses sebelum HTML muncul) ---

// 1. Jika Tombol 'Tambah Item' Ditekan
if(isset($_POST['tambah_item'])){
    $id_lay = $_POST['id_layanan'];
    $jml    = $_POST['jumlah'];

    // Ambil harga layanan
    $ambil_harga = mysqli_query($koneksi, "SELECT harga FROM layanan WHERE id_layanan = '$id_lay'");
    $h = mysqli_fetch_assoc($ambil_harga);
    $subtotal = $h['harga'] * $jml;

    // Masukkan ke detail
    $insert = mysqli_query($koneksi, "INSERT INTO detail_pesanan (id_pesanan, id_layanan, jumlah, subtotal) 
                            VALUES ('$id_pesanan', '$id_lay', '$jml', '$subtotal')");
    
    if($insert) {
        // HITUNG ULANG TOTAL BAYAR (Fix Omset 0)
        $cek_total = mysqli_query($koneksi, "SELECT SUM(subtotal) as total_akhir FROM detail_pesanan WHERE id_pesanan='$id_pesanan'");
        $hasil = mysqli_fetch_assoc($cek_total);
        $total_fix = $hasil['total_akhir'];

        // Simpan total baru ke tabel pesanan
        mysqli_query($koneksi, "UPDATE pesanan SET total_bayar = '$total_fix' WHERE id_pesanan='$id_pesanan'");
    }
    
    // Refresh agar data langsung muncul
    echo "<script>window.location.href='detail.php?id=$id_pesanan';</script>";
}

// 2. Jika Tombol 'Update Status' Ditekan
if(isset($_POST['update_status'])){
    $stat = $_POST['status_baru'];
    mysqli_query($koneksi, "UPDATE pesanan SET status='$stat' WHERE id_pesanan='$id_pesanan'");
    echo "<script>alert('Status berhasil diupdate!'); window.location.href='detail.php?id=$id_pesanan';</script>";
}

// 3. Ambil Data Header Pesanan untuk Ditampilkan
$query_header = "SELECT p.*, pel.nama_pelanggan, pel.no_hp 
                 FROM pesanan p 
                 JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan 
                 WHERE p.id_pesanan = '$id_pesanan'";
$sql_header = mysqli_query($koneksi, $query_header);
$data = mysqli_fetch_assoc($sql_header);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pesanan #<?php echo $data['id_pesanan']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Quicksand', sans-serif; background: #e0eafc; padding: 20px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
        .btn-gradient { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border:none; }
        .header-title { color: #4a5568; font-weight: 700; }
    </style>
</head>
<body>
<div class="container" style="max-width: 900px;">
    
    <a href="index.php" class="btn btn-outline-secondary rounded-pill mb-3">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>

    <div class="card mb-4 p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="header-title mb-0">Nota Transaksi #<?php echo $data['id_pesanan']; ?></h4>
            <?php 
                $st = $data['status'];
                $cls = 'bg-secondary';
                if($st=='Baru') $cls='bg-primary';
                if($st=='Proses') $cls='bg-warning text-dark';
                if($st=='Selesai') $cls='bg-success';
                if($st=='Diambil') $cls='bg-info text-dark';
            ?>
            <span class="badge <?php echo $cls; ?> fs-6 rounded-pill px-3"><?php echo $st; ?></span>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <small class="text-muted">Nama Pelanggan</small><br>
                <span class="fw-bold fs-5"><?php echo $data['nama_pelanggan']; ?></span>
            </div>
            <div class="col-md-4">
                <small class="text-muted">Tanggal Masuk</small><br>
                <span class="fw-bold"><?php echo date('d M Y', strtotime($data['tgl_masuk'])); ?></span>
            </div>
            <div class="col-md-4">
                <small class="text-muted">Update Status Laundry</small>
                <form method="post" class="d-flex gap-2 mt-1">
                    <select name="status_baru" class="form-select form-select-sm">
                        <option value="Proses" <?php if($st=='Proses') echo 'selected'; ?>>Sedang Proses</option>
                        <option value="Selesai" <?php if($st=='Selesai') echo 'selected'; ?>>Selesai</option>
                        <option value="Diambil" <?php if($st=='Diambil') echo 'selected'; ?>>Sudah Diambil</option>
                    </select>
                    <button name="update_status" class="btn btn-sm btn-gradient px-3">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body bg-light rounded-3">
            <h6 class="fw-bold mb-3 text-primary"><i class="bi bi-cart-plus"></i> Tambah Item Cucian</h6>
            <form method="post" class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label class="small text-muted">Pilih Layanan</label>
                    <select name="id_layanan" class="form-control" required>
                        <option value="">-- Pilih Menu --</option>
                        <?php
                        $layanan = mysqli_query($koneksi, "SELECT * FROM layanan");
                        while($l = mysqli_fetch_assoc($layanan)){
                            echo "<option value='$l[id_layanan]'>$l[nama_layanan] - Rp.".number_format($l['harga'])."/$l[satuan]</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="small text-muted">Jumlah (Kg / Pcs)</label>
                    <input type="number" name="jumlah" class="form-control" placeholder="0" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" name="tambah_item" class="btn btn-success w-100">
                        <i class="bi bi-plus-lg"></i> Tambah
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card p-4">
        <h5 class="fw-bold mb-3">Rincian Tagihan</h5>
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Layanan</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q_detail = "SELECT dp.*, l.nama_layanan, l.harga, l.satuan 
                             FROM detail_pesanan dp 
                             JOIN layanan l ON dp.id_layanan = l.id_layanan 
                             WHERE dp.id_pesanan = '$id_pesanan'";
                $res_detail = mysqli_query($koneksi, $q_detail);
                $total_akhir = 0;

                while($row = mysqli_fetch_assoc($res_detail)){
                    $total_akhir += $row['subtotal'];
                    echo "<tr>
                            <td>$row[nama_layanan]</td>
                            <td>Rp. ".number_format($row['harga'])."</td>
                            <td>$row[jumlah] $row[satuan]</td>
                            <td class='text-end fw-bold'>Rp. ".number_format($row['subtotal'])."</td>
                          </tr>";
                }
                ?>
            </tbody>
            <tfoot class="bg-white">
                <tr>
                    <td colspan="3" class="text-end fw-bold fs-5">TOTAL YANG HARUS DIBAYAR</td>
                    <td class="text-end fw-bold fs-4 text-primary">Rp. <?php echo number_format($total_akhir); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>

</div>
</body>
</html>