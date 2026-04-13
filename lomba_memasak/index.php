<?php 
session_start();
// CEK KEAMANAN: Kalau belum login, tendang ke halaman login
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
    exit;
}
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIMKMN Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #2c3e50; color: #333; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: #ecf0f1; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
        
        /* CSS BANNER */
        .banner-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
            border-bottom: 5px solid #d35400;
        }

        /* HEADER */
        .header { background: white; padding: 20px; text-align: center; border-bottom: 1px solid #ddd; position: relative; }
        .header h1 { color: #d35400; margin: 0; font-weight: 800; font-size: 2.5em; }
        .logout-btn { position: absolute; top: 20px; right: 20px; background: #c0392b; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; transition: 0.3s; }
        .logout-btn:hover { background: #e74c3c; }

        /* TOMBOL DAFTAR */
        .btn-add { background: #d35400; color: white; display:block; width:220px; margin: 25px auto; padding: 12px; text-align:center; font-weight:bold; border-radius: 50px; text-decoration: none; box-shadow: 0 4px 6px rgba(0,0,0,0.2); }
        .btn-add:hover { background: #e67e22; transform: translateY(-2px); }

        /* TABEL */
        .table-area { padding: 0 20px 40px 20px; }
        table { width: 100%; border-collapse: separate; border-spacing: 0; background: white; border-radius: 8px; overflow: hidden; }
        th { background: #34495e; color: white; padding: 15px; text-transform: uppercase; font-size: 0.9em; letter-spacing: 1px; }
        td { padding: 15px; border-bottom: 1px solid #eee; text-align: center; vertical-align: middle; }
        tr:hover { background-color: #f9f9f9; }

        /* TOMBOL AKSI (Warna-warni) */
        .action-group { display: flex; justify-content: center; gap: 5px; }
        .btn { padding: 6px 12px; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; font-weight: bold; }
        
        .btn-nilai { background-color: #27ae60; } /* Hijau */
        .btn-lihat { background-color: #2980b9; } /* Biru */
        .btn-edit  { background-color: #f39c12; } /* Kuning */
        .btn-hapus { background-color: #c0392b; } /* Merah */
        
        .btn:hover { opacity: 0.8; }
    </style>
</head>
<body>

<div class="container">
    
    <img src="banner.jpg" alt="Banner Kompetisi" class="banner-img" onerror="this.style.display='none'">

    <div class="header">
        <a href="logout.php" class="logout-btn" onclick="return confirm('Yakin ingin logout?')">Logout</a>
        <h1>SIMKMN</h1>
        <p>Halo, <b><?php echo $_SESSION['nama_lengkap']; ?></b>!</p>
    </div>

    <a href="input_resep.php" class="btn-add">+ Daftarkan Peserta Baru</a>

    <div class="table-area">
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="20%">Nama Peserta</th>
                    <th width="25%">Masakan & Kategori</th>
                    <th width="15%">Skor Rata-Rata</th>
                    <th width="35%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Query Data
                $query = "SELECT u.nama_lengkap, r.id_resep, r.judul_masakan, r.kategori, AVG(n.total_skor) as rata_rata
                          FROM resep r
                          JOIN peserta p ON r.id_peserta = p.id_peserta
                          JOIN users u ON p.id_user = u.id_user
                          LEFT JOIN penilaian n ON r.id_resep = n.id_resep
                          GROUP BY r.id_resep
                          ORDER BY rata_rata DESC";
                
                $result = mysqli_query($koneksi, $query);
                $no = 1;

                while($row = mysqli_fetch_assoc($result)) {
                    $skor = $row['rata_rata'] ? number_format($row['rata_rata'], 1) : "0.0";
                    
                    echo "<tr>
                        <td>".$no++."</td>
                        
                        <td style='text-align:left; font-weight:bold; color:#2c3e50;'>
                            ".$row['nama_lengkap']."
                        </td>
                        
                        <td style='text-align:left;'>
                            ".$row['judul_masakan']." <br>
                            <span style='font-size:0.85em; color:#7f8c8d; background:#eee; padding:2px 8px; border-radius:10px;'>".$row['kategori']."</span>
                        </td>
                        
                        <td><b style='font-size:1.4em; color:#d35400;'>".$skor."</b></td>
                        
                        <td>
                            <div class='action-group'>
                                <a href='nilai.php?id=".$row['id_resep']."' class='btn btn-nilai'>+ Nilai</a>
                                <a href='detail.php?id=".$row['id_resep']."' class='btn btn-lihat'>Lihat</a>
                                <a href='edit.php?id=".$row['id_resep']."' class='btn btn-edit'>Edit</a>
                                <a href='hapus.php?id=".$row['id_resep']."' class='btn btn-hapus' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Hapus</a>
                            </div>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>