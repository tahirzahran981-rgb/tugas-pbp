<?php 
include 'koneksi.php'; 

// 1. Cek apakah ada ID masakan yang dikirim?
if(!isset($_GET['id'])) {
    // Jika tidak ada, kembalikan ke halaman depan
    header("Location: index.php");
    exit;
}

$id_resep = $_GET['id'];

// 2. Ambil Nama Masakan (Untuk Judul Halaman)
$query_info = mysqli_query($koneksi, "SELECT judul_masakan FROM resep WHERE id_resep='$id_resep'");
$data_masakan = mysqli_fetch_assoc($query_info);

// Jika data masakan tidak ditemukan (misal ID salah)
if(!$data_masakan){
    echo "Data masakan tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Juri - Gastronovsky</title>
    <style>
        body { background-color: #2c3e50; font-family: sans-serif; display: flex; justify-content: center; padding-top: 50px; }
        .card { background: white; padding: 30px; width: 400px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.2); text-align: center; }
        h2 { color: #27ae60; margin-bottom: 5px; }
        p { color: #555; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; background: #27ae60; color: white; border: none; font-weight: bold; cursor: pointer; border-radius: 5px; font-size: 16px;}
        .btn:hover { background: #2ecc71; }
        .back { display: block; margin-top: 15px; color: #7f8c8d; text-decoration: none; }
    </style>
</head>
<body>

<div class="card">
    <h2>TAMBAH JURI BARU</h2>
    <p>Menu: <b><?php echo $data_masakan['judul_masakan']; ?></b></p>
    <hr style="border: 0; border-top: 1px solid #eee; margin-bottom: 20px;">

    <form method="POST">
        <label style="float:left; font-weight:bold; font-size:14px; margin-bottom:5px;">Nama Juri:</label>
        <input type="text" name="nama_juri" placeholder="Contoh: Chef Juna, Pak RT..." required>

        <label style="float:left; font-weight:bold; font-size:14px; margin-bottom:5px;">Skor (0-100):</label>
        <input type="number" name="skor" min="0" max="100" placeholder="0" required>

        <label style="float:left; font-weight:bold; font-size:14px; margin-bottom:5px;">Catatan / Komentar:</label>
        <textarea name="catatan" placeholder="Komentar tentang rasa..." rows="3"></textarea>

        <button type="submit" name="simpan" class="btn">+ Simpan Nilai</button>
        <a href="index.php" class="back">Kembali ke Dashboard</a>
    </form>
</div>

</body>
</html>

<?php
// 3. Proses Penyimpanan Data ke Database
if(isset($_POST['simpan'])){
    $nama = $_POST['nama_juri'];
    $skor = $_POST['skor'];
    $cat  = $_POST['catatan'];

    // Query INSERT (Menambah data baru, bukan menimpa)
    $simpan = mysqli_query($koneksi, "INSERT INTO penilaian (id_resep, nama_juri, total_skor, catatan) VALUES ('$id_resep', '$nama', '$skor', '$cat')");

    if($simpan){
        // Jika berhasil, balik ke halaman utama
        echo "<script>alert('Nilai berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>