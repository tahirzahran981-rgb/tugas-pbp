<?php
/**
 * Tugas 3: Implementasi Fungsi Build-in Array dan String
 * Nama: [Isi Nama Anda]
 * Tema: Sistem Manajemen Data KOPDAST
 */

echo "=== SISTEM DATA KOPDAST (ARRAY) === \n";

// 1. Array berisi daftar plat nomor kendaraan anggota KOPDAST
$armada = ["DT 1234 AB", "DT 5678 CD", "DT 9012 EF", "DT 3456 GH", "DT 1122 IJ"];

// Fungsi Array: count() untuk menghitung total armada
echo "Jumlah total armada terdaftar: " . count($armada) . " unit.\n";

// Fungsi Array: sort() untuk mengurutkan plat nomor
sort($armada);
echo "Daftar armada (Urut sesuai Plat): " . implode(", ", $armada) . "\n";

// Fungsi Array: shuffle() untuk mengacak jadwal piket/antrean
shuffle($armada);
echo "Rekomendasi antrean hari ini: " . $armada[0] . "\n\n";


echo "=== INFORMASI LEGALITAS (STRING) === \n";

// 2. Variabel String Nama Koperasi
$nama_lengkap = "Koperasi Daksa Adhiraja Sukses";

// Fungsi String: strtoupper() untuk keperluan header laporan (Kapital)
echo "Nama Resmi: " . strtoupper($nama_lengkap) . "\n";

// Fungsi String: substr() untuk mengambil kata depan saja
echo "Kategori Badan: " . substr($nama_lengkap, 0, 8) . "\n";

// Fungsi String: strlen() untuk menghitung panjang karakter nama koperasi
echo "Panjang karakter nama: " . strlen($nama_lengkap) . " karakter.\n";

?>