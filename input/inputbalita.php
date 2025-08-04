<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include_once __DIR__ . '/../config/db/database.php';
$conn = Database::getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $nama_orang_tua = $_POST['nama_orang_tua'];
    $alamat = $_POST['alamat'];
    $nomor_kms = $_POST['nomor_kms'];

    $query = "INSERT INTO balita (nama_balita, tanggal_lahir, jenis_kelamin, nama_orang_tua, alamat, nomor_kms) 
              VALUES ('$nama', '$tanggal_lahir', '$jenis_kelamin', '$nama_orang_tua', '$alamat', '$nomor_kms')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
        alert('Data berhasil disimpan!');
        window.location.href = '../dashboard.php?page=data/databalita.php';
        </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    exit(); 
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Input Data Balita</title>
    <link rel="stylesheet" href="../config/css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <header>
        <div class="logo"> <i class="fas fa-baby-carriage"></i> Posyandu</div>
    </header>

    <div class="input">
        <h2>Input Data Balita</h2>
        <form id="formSimpan" action="inputbalita.php" method="POST">
            <label>Nama :</label>
            <input type="text" name="nama" placeholder="Masukkan nama" required>

            <label for="tl">Tanggal Lahir :</label>
            <input type="date" name="tanggal_lahir" required>

            <label>Jenis Kelamin :</label>
            <select name="jenis_kelamin" required>
                <option value="" disabled selected>Pilih Jenis Kelamin</option>
                <option value="laki-laki">Laki-laki</option>
                <option value="perempuan">Perempuan</option>
            </select>

            <label>Nama Orang Tua :</label>
            <input type="text" name="nama_orang_tua" placeholder="Masukkan Nama Orang Tua" required>

            <label>Alamat :</label>
            <input type="text" name="alamat" placeholder="Masukkan Alamat" required>

            <label>Nomor KMS :</label>
            <input type="text" name="nomor_kms" placeholder="Masukkan No KMS" required>

            <button type="submit">Simpan</button>
            <button type="button" onclick="history.back()">Kembali</button>
        </form>
    </div>
    <script src="../config/js/script.js"></script>
</body>
</html>
