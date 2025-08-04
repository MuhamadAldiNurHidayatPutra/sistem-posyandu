<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include_once __DIR__ . '/../config/db/database.php';
$conn = Database::getConnection();

if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak valid!'); window.location.href='datakonsultasi.php';</script>";
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

$query = "SELECT * FROM konsultasi WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='datakonsultasi.php';</script>";
    exit;
}

if (isset($_POST['simpan'])) {
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal_konsultasi']);
    $nama_balita = mysqli_real_escape_string($conn, $_POST['nama_balita']);
    $nama_dokter = mysqli_real_escape_string($conn, $_POST['nama_dokter']);
    $keluhan = mysqli_real_escape_string($conn, $_POST['keluhan']);
    $saran_dokter = mysqli_real_escape_string($conn, $_POST['saran_dokter']);

    $sql = "UPDATE konsultasi SET 
                tanggal_konsultasi = '$tanggal', 
                nama_balita = '$nama_balita', 
                nama_dokter = '$nama_dokter', 
                keluhan = '$keluhan', 
                saran_dokter = '$saran_dokter' 
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
            alert('Data berhasil diperbarui!');
            window.location.href = '../dashboard.php?page=data/datakonsultasi.php';
            </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$balita_query = "SELECT nama_balita FROM balita";
$balita_result = mysqli_query($conn, $balita_query);

$dokter_query = "SELECT nama_dokter FROM dokter";
$dokter_result = mysqli_query($conn, $dokter_query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Konsultasi</title>
    <link rel="stylesheet" href="../config/css/style.css">
</head>
<body>

    <header>
        <div class="logo"><i class="fas fa-baby-carriage"></i> Posyandu</div>
    </header>

    <div class="input">
    <h2>Edit Jadwal Posyandu</h2>
        <form method="POST">
            <label for="tanggal_konsultasi">Tanggal Konsultasi:</label>
            <input type="date" name="tanggal_konsultasi" value="<?= $data['tanggal_konsultasi']; ?>" required>

            <label for="nama_balita">Nama Balita:</label>
            <select name="nama_balita" required>
                <option value="">-- Pilih Balita --</option>
                <?php while ($row = mysqli_fetch_assoc($balita_result)) { ?>
                    <option value="<?= $row['nama_balita']; ?>" <?= ($row['nama_balita'] == $data['nama_balita']) ? 'selected' : ''; ?>>
                        <?= $row['nama_balita']; ?>
                    </option>
                <?php } ?>
            </select>

            <label for="nama_dokter">Nama Dokter:</label>
            <select name="nama_dokter" required>
                <option value="">-- Pilih Dokter --</option>
                <?php while ($row = mysqli_fetch_assoc($dokter_result)) { ?>
                    <option value="<?= $row['nama_dokter']; ?>" <?= ($row['nama_dokter'] == $data['nama_dokter']) ? 'selected' : ''; ?>>
                        <?= $row['nama_dokter']; ?>
                    </option>
                <?php } ?>
            </select>

            <label for="keluhan">Keluhan:</label>
            <textarea name="keluhan" required><?= $data['keluhan']; ?></textarea>

            <label for="saran_dokter">Saran Dokter:</label>
            <textarea name="saran_dokter" required><?= $data['saran_dokter']; ?></textarea>

            <button type="submit" name="simpan">Update</button>
            <button type="button" onclick="history.back()">Kembali</button>
        </form>
    </div>

</body>
</html>
