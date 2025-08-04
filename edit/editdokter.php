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

    $sql = "SELECT * FROM dokter WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $dokter = mysqli_fetch_assoc($result);
    } else {
        echo "Dokter tidak ditemukan.";
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_dokter = $_POST['nama_dokter'];
    $spesialisasi = $_POST['spesialisasi'];
    $nomor_hp = $_POST['nomor_hp'];
    $jadwal_konsultasi = $_POST['jadwal_konsultasi'];

    $sql = "UPDATE dokter SET nama_dokter = '$nama_dokter', spesialisasi = '$spesialisasi', nomor_hp = '$nomor_hp', jadwal_konsultasi = '$jadwal_konsultasi' WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
            alert('Data berhasil diperbarui!');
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
    <title>Edit Data Dokter</title>
    <link rel="stylesheet" href="../config/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>

    <header>
        <div class="logo"><i class="fas fa-baby-carriage"></i> Posyandu</div>
    </header>

    <div class="input">
        <h2>Edit Data Dokter</h2>
        <form method="POST" action="editdokter.php?id=<?php echo $dokter['id']; ?>">
            <label>Nama Dokter :</label>
            <input type="text" name="nama_dokter" value="<?php echo $dokter['nama_dokter']; ?>" required>

            <label>Spesialis :</label>
            <select name="spesialisasi" required>
                <option value="anak" <?php echo ($dokter['spesialisasi'] == 'anak') ? 'selected' : ''; ?>>Dokter Anak</option>
                <option value="umum" <?php echo ($dokter['spesialisasi'] == 'umum') ? 'selected' : ''; ?>>Dokter Umum</option>
            </select>

            <label>Telpon/hp :</label>
            <input type="text" name="nomor_hp" value="<?php echo $dokter['nomor_hp']; ?>" required>

            <label>Jadwal Dokter :</label>
            <input type="text" name="jadwal_konsultasi" value="<?php echo $dokter['jadwal_konsultasi']; ?>" required>

            <button type="submit">Update</button>
            <button type="button" onclick="history.back()">Kembali</button>
        </form>
    </div>

    <script src="config/js/script.js"></script>
</body>
</html>
