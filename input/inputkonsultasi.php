<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include_once __DIR__ . '/../config/db/database.php';
$conn = Database::getConnection();

$balitaQuery = $conn->query("SELECT nama_balita FROM balita");

$dokterQuery = $conn->query("SELECT nama_dokter FROM dokter");

if (isset($_POST['simpan'])) {
    $tanggal = $_POST['tanggal_konsultasi'];
    $nama_balita = $_POST['nama_balita'];
    $nama_dokter = $_POST['nama_dokter'];
    $keluhan = $_POST['keluhan'];
    $saran_dokter = $_POST['saran_dokter'];

    $stmt = $conn->prepare("INSERT INTO konsultasi (tanggal_konsultasi, nama_balita, nama_dokter, keluhan, saran_dokter) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $tanggal, $nama_balita, $nama_dokter, $keluhan, $saran_dokter);

    if ($stmt->execute()) {
        echo "<script>
            alert('Data berhasil di simpan!');
            window.location.href = '../dashboard.php?page=data/datakonsultasi.php';
            </script>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Konsultasi</title>
    <link rel="stylesheet" href="../config/css/style.css">
</head>
<body>

    <header>
        <div class="logo"><i class="fas fa-stethoscope"></i> Posyandu</div>
    </header>

    <div class="input">
        <h2>Input Data Konsultasi</h2>
        <form method="post">
            <label>Tanggal Konsultasi:</label>
            <input type="date" name="tanggal_konsultasi" required>

            <label>Nama Balita:</label>
            <select name="nama_balita" required>
                <option value="">Pilih Balita</option>
                <?php while ($row = $balitaQuery->fetch_assoc()): ?>
                    <option value="<?= $row['nama_balita']; ?>"><?= $row['nama_balita']; ?></option>
                <?php endwhile; ?>
            </select>

            <label>Nama Dokter:</label>
            <select name="nama_dokter" required>
                <option value="">Pilih Dokter</option>
                <?php while ($row = $dokterQuery->fetch_assoc()): ?>
                    <option value="<?= $row['nama_dokter']; ?>"><?= $row['nama_dokter']; ?></option>
                <?php endwhile; ?>
            </select>

            <label>Keluhan:</label>
            <textarea name="keluhan" required></textarea>

            <label>Saran Dokter:</label>
            <textarea name="saran_dokter" required></textarea>

            <button type="submit" name="simpan">Simpan</button>
            <button type="button" onclick="history.back()">Kembali</button>
        </form>
    </div>

</body>
</html>
