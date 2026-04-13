<?php 
include 'koneksi.php'; 

// 1. Cek apakah ada ID yang dikirim?
if(!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// 2. QUERY AMBIL INFO PESERTA & MAKANAN (JOIN 3 TABEL)
$query_info = "SELECT r.*, p.asal_daerah, u.nama_lengkap 
               FROM resep r
               JOIN peserta p ON r.id_peserta = p.id_peserta
               JOIN users u ON p.id_user = u.id_user
               WHERE r.id_resep = '$id'";

$result_info = mysqli_query($koneksi, $query_info);
$info = mysqli_fetch_assoc($result_info);

// Jika data tidak ditemukan (misal ID salah)
if(!$info){
    echo "Data tidak ditemukan.";
    exit;
}

// 3. QUERY AMBIL SEMUA KOMENTAR JURI
$query_nilai = "SELECT * FROM penilaian WHERE id_resep = '$id'";
$result_nilai = mysqli_query($koneksi, $query_nilai);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail - <?php echo $info['judul_masakan']; ?></title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #2c3e50; color: #333; margin: 0; padding: 40px; }
        .container { max-width: 900px; margin: 0 auto; }

        /* KARTU PROFIL UTAMA */
        .profile-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            display: flex;
            align-items: flex-start;
            gap: 30px;
            border-left: 10px solid #d35400;
        }

        .food-icon { font-size: 80px; line-height: 1; }
        
        .info-content h1 { margin: 0 0 10px 0; color: #d35400; font-size: 2.5em; text-transform: uppercase; }
        .badge { background: #eee; padding: 5px 12px; border-radius: 20px; font-size: 0.9em; font-weight: bold; color: #555; display: inline-block; margin-right: 5px; margin-bottom: 15px; }
        .badge-category { background: #fce4d6; color: #d35400; }
        
        .description {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
            font-style: italic;
            color: #666;
            line-height: 1.6;
            border-left: 4px solid #ccc;
        }

        /* BAGIAN REVIEW JURI */
        .review-section { margin-top: 40px; }
        .section-title { color: #ecf0f1; border-bottom: 2px solid #e67e22; padding-bottom: 10px; margin-bottom: 20px; font-size: 1.8em; font-weight: 300; }

        .reviews-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .review-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            position: relative;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .review-card:hover { transform: translateY(-5px); }

        .score-circle {
            position: absolute;
            top: -15px;
            right: -15px;
            width: 50px;
            height: 50px;
            background: #27ae60;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2em;
            border: 4px solid #2c3e50;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .judge-name { font-weight: bold; color: #2c3e50; font-size: 1.1em; margin-bottom: 5px; display: block; }
        .comment-text { color: #7f8c8d; font-size: 0.95em; line-height: 1.5; margin-top: 10px; }
        
        .btn-back { 
            display: inline-block; 
            margin-top: 40px; 
            padding: 12px 25px; 
            background: #7f8c8d; 
            color: white; 
            text-decoration: none; 
            border-radius: 50px; 
            font-weight: bold; 
            transition: 0.3s;
        }
        .btn-back:hover { background: #95a5a6; }
    </style>
</head>
<body>

<div class="container">

    <div class="profile-card">
        <div class="food-icon">🍽️</div>
        <div class="info-content">
            <h1><?php echo $info['judul_masakan']; ?></h1>
            
            <div>
                <span class="badge">👤 Chef <?php echo $info['nama_lengkap']; ?></span>
                <span class="badge">📍 <?php echo $info['asal_daerah']; ?></span>
                <span class="badge badge-category">📂 <?php echo $info['kategori']; ?></span>
            </div>

            <div class="description">
                "<?php echo $info['deskripsi'] ? $info['deskripsi'] : "Belum ada deskripsi masakan."; ?>"
            </div>
        </div>
    </div>

    <div class="review-section">
        <h2 class="section-title">📝 Kata Para Juri</h2>

        <div class="reviews-grid">
            <?php 
            if(mysqli_num_rows($result_nilai) > 0) {
                while($row = mysqli_fetch_assoc($result_nilai)) { 
            ?>
                <div class="review-card">
                    <div class="score-circle"><?php echo $row['total_skor']; ?></div>
                    <span class="judge-name">👨‍🍳 <?php echo $row['nama_juri']; ?></span>
                    <hr style="border:0; border-top:1px solid #eee; margin: 10px 0;">
                    <div class="comment-text">
                        "<?php echo $row['catatan'] ? $row['catatan'] : "Tidak ada komentar spesifik."; ?>"
                    </div>
                </div>
            <?php 
                } 
            } else {
                echo "<p style='color:white; font-style:italic;'>Belum ada juri yang menilai masakan ini.</p>";
            }
            ?>
        </div>
    </div>

    <a href="index.php" class="btn-back">⬅ Kembali ke Dashboard</a>

</div>

</body>
</html>
