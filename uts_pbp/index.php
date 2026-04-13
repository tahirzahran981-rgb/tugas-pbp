<?php
// Cek apakah ada data yang dikirim lewat tombol Tambahkan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Menangkap data dari atribut 'name' di form
    $nama  = $_POST['Nama'];
    $nim   = $_POST['NIM'];
    $email = $_POST['Email']; 
    $jurasan = $_POST['Prodi'];

    // PHP mengirimkan instruksi alert ke Browser
    echo "<script>alert('Data Mahasiswa: $nama ($nim) berhasil diproses oleh PHP!');</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS PBP - CV Mahasiswa</title>
</head>
<body>
    <div class="header">
        <h1>Curriculum Vitae Mahasiswa</h1>
    </div>

    <div class="container">
        <div class="form-box">
            <h2 class="judul-form">Form Mahasiswa</h2>
        
            <div class="isi-form">
                <h3>Silahkan isi form dibawah ini</h3>
                <form id="cvForm" action="" method="POST">
                    <div class="input-group">
                        <input type="text" id="nama" name="Nama" placeholder="Silahkan isi Nama Anda" required>
                    </div>
                    <div class="input-group">
                        <input type="text" id="nim" name="NIM" placeholder="Silahkan isi NIM Anda" required>
                    </div>
                    <div class="input-group">
                        <input type="text" id="email" name="Email" placeholder="Silahkan isi Email Anda" required>
                    </div>
                    <div class="input-group">
                         <input type="text" id="jurusan" name="Prodi" placeholder="Silahkan Masukkan Prodi Anda" required>
                    </div>
                    <button type="submit">Tambahkan</button>
                </form>
            </div>
        </div>

        <div class="table-box">
            <h3>Daftar Data Mahasiswa</h3>
            <table border="1">
                <thead> 
                    <tr>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Email</th>
                        <th>Prodi</th>
                     </tr>
                </thead>
                <tbody id="dataTable">
                    </tbody>
            </table>
        </div>
    </div> 
    
    <script src="script.js"></script> 
</body>
</html>
