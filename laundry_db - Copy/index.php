<?php 
include 'koneksi.php'; 

// --- DATA DASHBOARD ---
$total_pesanan   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesanan"))['total'];
$total_proses    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesanan WHERE status = 'Proses'"))['total'];
$total_pelanggan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pelanggan"))['total'];
// Hitung omset sederhana (Total uang dari pesanan Selesai/Diambil)
$omset_data      = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_bayar) as total FROM pesanan WHERE status != 'Baru'"));
$omset           = $omset_data['total'] ? $omset_data['total'] : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry Admin Pro</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --card-bg: rgba(255, 255, 255, 0.95);
            --bg-body: #eef2f5;
        }

        body {
            font-family: 'Quicksand', sans-serif;
            background: #e0eafc; 
            background: -webkit-linear-gradient(to right, #cfdef3, #e0eafc); 
            background: linear-gradient(to right, #cfdef3, #e0eafc); 
            min-height: 100vh;
        }

        /* --- NAVBAR STYLING --- */
        .navbar-glass {
            background: var(--primary-gradient);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }
        .brand-text { font-weight: 700; letter-spacing: 1px; font-size: 1.5rem; }

        /* --- CARD WIDGETS --- */
        .stat-card {
            border: none;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(118, 75, 162, 0.2);
        }
        .icon-bg {
            position: absolute;
            right: -10px;
            bottom: -10px;
            font-size: 5rem;
            opacity: 0.1;
            transform: rotate(-15deg);
        }

        /* --- TABLE MODERN (FLOATING ROWS) --- */
        .table-modern {
            border-collapse: separate;
            border-spacing: 0 15px; /* Jarak antar baris */
        }
        .table-modern thead th {
            border: none;
            background: transparent;
            color: #6c757d;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }
        .table-modern tbody tr {
            background: #fff;
            box-shadow: 0 5px 10px rgba(0,0,0,0.02);
            transition: transform 0.2s;
        }
        .table-modern tbody tr:hover {
            transform: scale(1.01);
            background: #fdfdfd;
        }
        .table-modern td {
            border: none;
            padding: 20px;
            vertical-align: middle;
        }
        .table-modern td:first-child { border-top-left-radius: 15px; border-bottom-left-radius: 15px; }
        .table-modern td:last-child { border-top-right-radius: 15px; border-bottom-right-radius: 15px; }

        /* --- STATUS BADGES (PASTEL STYLE) --- */
        .badge-soft {
            padding: 8px 12px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 0.8rem;
        }
        .bg-soft-primary { background-color: #dbeafe; color: #1e40af; }
        .bg-soft-warning { background-color: #fef3c7; color: #92400e; }
        .bg-soft-success { background-color: #d1fae5; color: #065f46; }
        .bg-soft-info    { background-color: #cffafe; color: #155e75; }

        /* --- BUTTONS --- */
        .btn-gradient {
            background: var(--primary-gradient);
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(118, 75, 162, 0.4);
            transition: 0.3s;
        }
        .btn-gradient:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            box-shadow: 0 6px 20px rgba(118, 75, 162, 0.6);
            color: white;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark navbar-glass mb-5">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <i class="bi bi-droplet-fill me-2 fs-3 text-info"></i> 
                <span class="brand-text">Ocean Laundry</span>
            </a>
            <div class="text-white opacity-75 d-none d-md-block">
                Sistem Manajemen Terintegrasi v2.0
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        
        <div class="d-flex justify-content-between align-items-end mb-4 animate__animated animate__fadeInDown">
            <div>
                <h2 class="fw-bold text-dark mb-1">Dashboard Overview</h2>
                <p class="text-muted mb-0">Selamat datang kembali, Admin! Berikut ringkasan hari ini.</p>
            </div>
            <div>
                <a href="tambah_layanan.php" class="btn btn-light text-primary rounded-pill fw-bold me-2 shadow-sm">
                    <i class="bi bi-tags-fill"></i> Layanan
                </a>
                <a href="tambah_pelanggan.php" class="btn btn-light text-success rounded-pill fw-bold shadow-sm">
                    <i class="bi bi-people-fill"></i> Pelanggan
                </a>
            </div>
        </div>

        <div class="row g-4 mb-5 animate__animated animate__fadeInUp">
            <div class="col-md-3">
                <div class="stat-card p-4">
                    <div class="icon-bg text-primary"><i class="bi bi-receipt"></i></div>
                    <h5 class="text-muted small fw-bold text-uppercase">Total Pesanan</h5>
                    <h2 class="fw-bold mb-0 text-primary"><?php echo $total_pesanan; ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card p-4">
                    <div class="icon-bg text-warning"><i class="bi bi-hourglass-split"></i></div>
                    <h5 class="text-muted small fw-bold text-uppercase">Sedang Proses</h5>
                    <h2 class="fw-bold mb-0 text-warning"><?php echo $total_proses; ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card p-4">
                    <div class="icon-bg text-success"><i class="bi bi-wallet2"></i></div>
                    <h5 class="text-muted small fw-bold text-uppercase">Estimasi Omset</h5>
                    <h2 class="fw-bold mb-0 text-success">Rp. <?php echo number_format($omset/1000); ?>k</h2>
                </div>
            </div>
             <div class="col-md-3">
                <div class="stat-card p-4" style="background: linear-gradient(135deg, #FF6B6B 0%, #FF8E53 100%); color: white;">
                    <div class="icon-bg text-white"><i class="bi bi-person-heart"></i></div>
                    <h5 class="small fw-bold text-uppercase text-white-50">Pelanggan Setia</h5>
                    <h2 class="fw-bold mb-0"><?php echo $total_pelanggan; ?></h2>
                </div>
            </div>
        </div>

        <div class="animate__animated animate__fadeInUp animate__delay-1s">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-secondary">Antrian Cucian Terkini</h5>
                <a href="tambah_pesanan.php" class="btn btn-gradient">
                    <i class="bi bi-plus-lg me-1"></i> Buat Pesanan Baru
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>ID Nota</th>
                            <th>Pelanggan</th>
                            <th>Tanggal Masuk</th>
                            <th>Status Laundry</th>
                            <th>Total Tagihan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT p.*, pel.nama_pelanggan 
                                  FROM pesanan p 
                                  JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan
                                  ORDER BY p.id_pesanan DESC LIMIT 10"; 
                        $result = mysqli_query($koneksi, $query);

                        if(mysqli_num_rows($result) > 0){
                            while($row = mysqli_fetch_assoc($result)) {
                                // Logic Badge Pastel
                                $badge_class = 'bg-secondary text-white';
                                $icon = '';
                                
                                if($row['status'] == 'Baru') { $badge_class = 'bg-soft-primary'; $icon='bi-star-fill'; }
                                if($row['status'] == 'Proses') { $badge_class = 'bg-soft-warning'; $icon='bi-gear-wide-connected'; }
                                if($row['status'] == 'Selesai') { $badge_class = 'bg-soft-success'; $icon='bi-check-circle-fill'; }
                                if($row['status'] == 'Diambil') { $badge_class = 'bg-soft-info'; $icon='bi-bag-check-fill'; }

                                // Format Rupiah yang cantik (hanya jika total > 0)
                                $total_rp = $row['total_bayar'] > 0 ? "Rp. " . number_format($row['total_bayar']) : "<span class='text-muted small'>Belum dihitung</span>";

                                echo "<tr>";
                                echo "<td class='fw-bold text-primary'>#" . $row['id_pesanan'] . "</td>";
                                echo "<td>
                                        <div class='d-flex align-items-center'>
                                            <div class='bg-light rounded-circle p-2 me-2 text-primary'><i class='bi bi-person-fill'></i></div>
                                            <span class='fw-bold text-dark'>" . $row['nama_pelanggan'] . "</span>
                                        </div>
                                      </td>";
                                echo "<td class='text-muted'>" . date('d M, Y', strtotime($row['tgl_masuk'])) . "</td>";
                                echo "<td><span class='badge-soft $badge_class'><i class='bi $icon me-1'></i> " . $row['status'] . "</span></td>";
                                echo "<td class='fw-bold text-dark'>$total_rp</td>";
                                echo "<td class='text-end'>
                                        <a href='detail.php?id=".$row['id_pesanan']."' class='btn btn-sm btn-outline-primary rounded-pill px-3'>
                                            Detail
                                        </a>
                                        <a href='hapus.php?id=".$row['id_pesanan']."' class='btn btn-sm btn-outline-danger rounded-pill px-3' onclick='return confirm(\"Yakin hapus?\")'>
                                            <i class='bi bi-trash'></i>
                                        </a>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center py-5 text-muted'>Belum ada data. Yuk tambah pesanan baru!</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
</body>
</html>