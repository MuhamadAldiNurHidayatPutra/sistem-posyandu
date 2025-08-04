<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include_once __DIR__ . '/../config/db/database.php';
$conn = Database::getConnection();

if (isset($_POST['simpan'])) {
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $waktu = mysqli_real_escape_string($conn, $_POST['waktu']);
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $kegiatan = mysqli_real_escape_string($conn, $_POST['kegiatan']);
    $kader_bertugas = mysqli_real_escape_string($conn, $_POST['kader_bertugas']);

    $sql = "INSERT INTO jadwal_posyandu (tanggal, waktu, lokasi, kegiatan, kader_bertugas) 
            VALUES ('$tanggal', '$waktu', '$lokasi', '$kegiatan', '$kader_bertugas')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
            alert('Data berhasil di simpan!');
            window.location.href = '../dashboard.php?page=data/datajadwalposyandu.php';
            </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$kader_query = "SELECT nama_kader FROM kader_posyandu";
$kader_result = mysqli_query($conn, $kader_query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Jadwal Posyandu</title>
    <link rel="stylesheet" href="../config/css/style.css">
</head>
<body>

    <header>
        <div class="logo"><i class="fas fa-calendar-alt"></i> Posyandu</div>
    </header>

    <div class="input">
        <h2>Tambah Jadwal Posyandu</h2>
        <form method="POST">
            <label for="tanggal">Tanggal:</label>
            <input type="date" name="tanggal" required>

            <label for="waktu">Waktu:</label>
            <select name="waktu" required>
                <option value="" disabled selected>Pilih Waktu</option>
                <option value="08.00 - 11.00">08.00 - 11.00</option>
                <option value="09.00 - 12.00">09.00 - 12.00</option>
                <option value="10.00 - 13.00">10.00 - 13.00</option>
                <option value="13.00 - 16.00">13.00 - 16.00</option>
            </select>

            <label for="lokasi">Lokasi:</label>
            <input type="text" name="lokasi" placeholder="Masukkan lokasi" required>

            <label for="kegiatan">Kegiatan:</label>
            <textarea name="kegiatan" placeholder="Penimbangan, Imunisasi, Penyuluhan" required></textarea>

            <label for="kader_bertugas">Kader yang Bertugas:</label>
            <select name="kader_bertugas" required>
                <option value="">-- Pilih Kader --</option>
                <?php while ($row = mysqli_fetch_assoc($kader_result)) { ?>
                    <option value="<?= $row['nama_kader']; ?>"><?= $row['nama_kader']; ?></option>
                <?php } ?>
            </select>

            <button type="submit" name="simpan">Simpan</button>
            <button type="button" onclick="history.back()">Kembali</button>
        </form>
    </div>

</body>
</html>
