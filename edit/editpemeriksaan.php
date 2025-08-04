<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include_once __DIR__ . '/../config/db/database.php';
$conn = Database::getConnection();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $stmt = $conn->prepare("SELECT * FROM pemeriksaan WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "<script>alert('Data tidak ditemukan!'); window.location.href='datapemeriksaan.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('ID tidak ditemukan!'); window.location.href='datapemeriksaan.php';</script>";
    exit();
}

if (isset($_POST['update'])) {
    $tanggal = $_POST['tanggal_pemeriksaan'];
    $nama_balita = $_POST['nama_balita'];
    $umur = $_POST['umur'];
    $berat = $_POST['berat_badan'];
    $tinggi = $_POST['tinggi_badan'];
    $lingkar = $_POST['lingkar_kepala'];
    $status_gizi = $_POST['status_gizi'];
    $imunisasi = $_POST['imunisasi'];

    $stmt = $conn->prepare("UPDATE pemeriksaan SET tanggal_pemeriksaan=?, nama_balita=?, umur=?, berat_badan=?, tinggi_badan=?, lingkar_kepala=?, status_gizi=?, imunisasi=? WHERE id=?");
    $stmt->bind_param("ssiidsssi", $tanggal, $nama_balita, $umur, $berat, $tinggi, $lingkar, $status_gizi, $imunisasi, $id);

    if ($stmt->execute()) {
        echo "<script>
            alert('Data berhasil diperbarui!');
            window.location.href = '../dashboard.php?page=data/datapemeriksaan.php';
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
    <title>Edit Pemeriksaan</title>
    <link rel="stylesheet" href="../config/css/style.css">
</head>
<body>

    <header>
        <div class="logo"><i class="fas fa-baby"></i> Posyandu</div>
    </header>

    <div class="input">
        <h2>Edit Data Pemeriksaan</h2>
        <form method="post">
            <label>Tanggal Pemeriksaan:</label>
            <input type="date" name="tanggal_pemeriksaan" value="<?= $row['tanggal_pemeriksaan']; ?>" required>

            <label>Nama Balita:</label>
            <input type="text" name="nama_balita" value="<?= $row['nama_balita']; ?>" required>

            <label>Umur (bulan):</label>
            <input type="number" name="umur" value="<?= $row['umur']; ?>" required>

            <label>Berat Badan (kg):</label>
            <input type="number" step="0.1" name="berat_badan" value="<?= $row['berat_badan']; ?>" required>

            <label>Tinggi Badan (cm):</label>
            <input type="number" step="0.1" name="tinggi_badan" value="<?= $row['tinggi_badan']; ?>" required>

            <label>Lingkar Kepala (cm):</label>
            <input type="number" step="0.1" name="lingkar_kepala" value="<?= $row['lingkar_kepala']; ?>" required>

            <label>Status Gizi:</label>
            <select name="status_gizi" required>
                <option value="Gizi Baik" <?= $row['status_gizi'] == 'Gizi Baik' ? 'selected' : ''; ?>>Gizi Baik</option>
                <option value="Gizi Kurang" <?= $row['status_gizi'] == 'Gizi Kurang' ? 'selected' : ''; ?>>Gizi Kurang</option>
                <option value="Gizi Buruk" <?= $row['status_gizi'] == 'Gizi Buruk' ? 'selected' : ''; ?>>Gizi Buruk</option>
                <option value="Obesitas" <?= $row['status_gizi'] == 'Obesitas' ? 'selected' : ''; ?>>Obesitas</option>
            </select>

            <label>Imunisasi:</label>
            <input type="text" name="imunisasi" value="<?= $row['imunisasi']; ?>" required>

            <button type="submit" name="update">Update</button>
            <button type="button" onclick="history.back()">Kembali</button>
        </form>
    </div>

</body>
</html>
