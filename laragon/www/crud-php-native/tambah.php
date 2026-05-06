<?php
// Panggil koneksi database
require_once 'config/koneksi.php';

// Cek apakah ada data yang dikirim dari form (method POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Tangkap data dari form pop-up
    $nama_siswa = $_POST['nama_siswa'];
    $kelas      = $_POST['kelas'];
    $tanggal    = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];

    // Query untuk menyimpan data ke database
    $query = "INSERT INTO tb_absensi (nama_siswa, kelas, tanggal, keterangan) 
              VALUES ('$nama_siswa', '$kelas', '$tanggal', '$keterangan')";

    // Eksekusi query dan cek apakah berhasil
    if ($conn->query($query) === TRUE) {
        // Jika berhasil disimpan, otomatis kembali ke halaman utama
        // Catatan: Pastikan nama file halaman utama kamu adalah 'index.php'
        // Jika namanya berbeda (misal: tampil.php), ganti tulisan 'index.php' di bawah ini
        header("Location: index.php"); 
        exit;
    } else {
        // Tampilkan pesan error jika gagal
        echo "Gagal menyimpan data: " . $conn->error;
    }
} else {
    // Jika file ini diakses langsung tanpa lewat form, kembalikan ke halaman utama
    header("Location: index.php");
    exit;
}
?>