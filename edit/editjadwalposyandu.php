<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include_once __DIR__ . '/../config/db/database.php';
$conn = Database::getConnection();

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan!";
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

$sql = "SELECT * FROM jadwal_posyandu WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}

$kader_sql = "SELECT nama_kader FROM kader_posyandu";
$kader_result = mysqli_query($conn, $kader_sql);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $waktu = mysqli_real_escape_string($conn, $_POST['waktu']);
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $kegiatan = mysqli_real_escape_string($conn, $_POST['kegiatan']);
    $kader = mysqli_real_escape_string($conn, $_POST['kader_bertugas']);

    $update_sql = "UPDATE jadwal_posyandu 
                   SET tanggal='$tanggal', waktu='$waktu', lokasi='$lokasi', kegiatan='$kegiatan', kader_bertugas='$kader' 
                   WHERE id='$id'";

    if (mysqli_query($conn, $update_sql)) {
        echo "<script>
            alert('Data berhasil diperbarui!');
            window.location.href = '../dashboard.php?page=data/datajadwalposyandu.php';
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
    <title>Edit Jadwal Posyandu</title>
    <link rel="stylesheet" href="../config/css/style.css">
</head>
<body>

    <header>
        <div class="logo"><i class="fas fa-baby-carriage"></i> Posyandu</div>
    </header>

    <div class="input">
    <h2>Edit Jadwal Posyandu</h2>
        <form method="POST">
                <label for="tanggal">Tanggal:</label>
                <input type="date" name="tanggal" class="input-field" value="<?= $data['tanggal']; ?>" required>

                <label for="waktu">Waktu:</label>
                <select name="waktu" class="input-field" required>
                    <option value="" disabled>Pilih Waktu</option>
                    <option value="08.00 - 11.00" <?= ($data['waktu'] == "08.00 - 11.00") ? 'selected' : ''; ?>>08.00 - 11.00</option>
                    <option value="09.00 - 12.00" <?= ($data['waktu'] == "09.00 - 12.00") ? 'selected' : ''; ?>>09.00 - 12.00</option>
                    <option value="10.00 - 13.00" <?= ($data['waktu'] == "10.00 - 13.00") ? 'selected' : ''; ?>>10.00 - 13.00</option>
                    <option value="13.00 - 16.00" <?= ($data['waktu'] == "13.00 - 16.00") ? 'selected' : ''; ?>>13.00 - 16.00</option>
                </select>

                <label for="lokasi">Lokasi:</label>
                <input type="text" name="lokasi" class="input-field" value="<?= $data['lokasi']; ?>" required>

                <label for="kegiatan">Kegiatan:</label>
                <textarea name="kegiatan" class="input-field" required><?= $data['kegiatan']; ?></textarea>

                <label for="kader_bertugas">Kader yang Bertugas:</label>
                <select name="kader_bertugas" required>
                    <option value="">-- Pilih Kader --</option>
                    <?php while ($row = mysqli_fetch_assoc($kader_result)) { ?>
                        <option value="<?= $row['nama_kader']; ?>" <?= ($data['kader_bertugas'] == $row['nama_kader']) ? 'selected' : ''; ?>>
                            <?= $row['nama_kader']; ?>
                        </option>
                    <?php } ?>
                </select>

                <button type="submit" class="btn-primary">Update</button>
                <button type="button" onclick="history.back()">Kembali</button>
        </form>
    </div>

</body>
</html>
