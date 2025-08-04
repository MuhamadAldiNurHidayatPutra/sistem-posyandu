<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include_once __DIR__ . '/../config/db/database.php';
$conn = Database::getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_dokter = $_POST['nama_dokter'];
    $spesialisasi = $_POST['spesialisasi'];
    $nomor_hp = $_POST['nomor_hp'];
    $jadwal_konsultasi = $_POST['jadwal_konsultasi'];

    $sql = "INSERT INTO dokter (nama_dokter, spesialisasi, nomor_hp, jadwal_konsultasi) 
            VALUES ('$nama_dokter', '$spesialisasi', '$nomor_hp', '$jadwal_konsultasi')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
            alert('Data berhasil di simpan!');
            window.location.href = '../dashboard.php?page=data/datadokter.php';
            </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Dokter</title>
    <link rel="stylesheet" href="../config/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>

    <header>
        <div class="logo"><i class="fas fa-baby-carriage"></i> Posyandu</div>
    </header>

    <div class="input">
        <h2>Input Data Dokter</h2>
        <form method="POST" action="inputdokter.php">
            <label>Nama Dokter :</label>
            <input type="text" name="nama_dokter" placeholder="Masukkan Nama" required>

            <label>Spesialis :</label>
            <select name="spesialisasi" required>
                <option value="" disabled selected>Pilih Spesialis</option>
                <option value="anak">Dokter Anak</option>
                <option value="umum">Dokter Umum</option>
            </select>

            <label>Telpon/hp :</label>
            <input type="text" name="nomor_hp" placeholder="Masukkan No telpon" required>

            <label>Jadwal Dokter :</label>
            <input type="text" name="jadwal_konsultasi" placeholder="Masukkan Jadwal" required>

            <button type="submit">Simpan</button>
            <button type="button" onclick="history.back()">Kembali</button>
        </form>
    </div>

    <script src="config/js/script.js"></script>
</body>
</html>
