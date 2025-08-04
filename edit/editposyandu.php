<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include_once __DIR__ . '/../config/db/database.php';
$conn = Database::getConnection();

if (isset($_GET['id'])) {
    $kode_posyandu = $_GET['id'];

    $query = "SELECT * FROM posyandu WHERE kode_posyandu = '$kode_posyandu'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    if (!$row) {
        echo "<script>alert('Data tidak ditemukan!'); window.location.href='dataposyandu.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('ID tidak valid!'); window.location.href='dataposyandu.php';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_posyandu = $_POST['nama_posyandu'];
    $alamat = $_POST['alamat'];
    $nama_ketua = $_POST['nama_ketua'];
    $nomor_telepon = $_POST['nomor_telepon'];
    $wilayah_kerja = $_POST['wilayah_kerja'];
    $jadwal_pelayanan = $_POST['jadwal_pelayanan'];
    $jenis_layanan = $_POST['jenis_layanan'];

    $updateQuery = "UPDATE posyandu SET nama_posyandu='$nama_posyandu', alamat_posyandu='$alamat', nama_ketua_posyandu='$nama_ketua', nomor_telepon_posyandu='$nomor_telepon', wilayah_kerja='$wilayah_kerja', jadwal_pelayanan='$jadwal_pelayanan', jenis_layanan='$jenis_layanan' WHERE kode_posyandu='$kode_posyandu'";

    if (mysqli_query($conn, $updateQuery)) {
        echo "<script>
            alert('Data berhasil diperbarui!');
            window.location.href = '../dashboard.php?page=data/dataposyandu.php';
            </script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Posyandu</title>
    <link rel="stylesheet" href="../config/css/style.css">
</head>
<body>
    <header>
        <div class="logo"> <i class="fas fa-baby-carriage"></i> Posyandu</div>
    </header>
    <div class="input">
        <h2>Edit Data Posyandu</h2>
        <form method="POST">
            <label>Kode Posyandu:</label>
            <input type="text" name="kode_posyandu" value="<?php echo $row['kode_posyandu']; ?>" readonly>

            <label>Nama Posyandu:</label>
            <input type="text" name="nama_posyandu" value="<?php echo $row['nama_posyandu']; ?>" required>

            <label>Alamat:</label>
            <input type="text" name="alamat" value="<?php echo $row['alamat_posyandu']; ?>" required>

            <label>Nama Ketua:</label>
            <input type="text" name="nama_ketua" value="<?php echo $row['nama_ketua_posyandu']; ?>" required>

            <label>Nomor Telepon:</label>
            <input type="text" name="nomor_telepon" value="<?php echo $row['nomor_telepon_posyandu']; ?>" required>

            <label>Wilayah Kerja:</label>
            <input type="text" name="wilayah_kerja" value="<?php echo $row['wilayah_kerja']; ?>" required>

            <label>Jadwal Pelayanan:</label>
            <input type="text" name="jadwal_pelayanan" value="<?php echo $row['jadwal_pelayanan']; ?>" required>

            <label>Jenis Layanan:</label>
            <input type="text" name="jenis_layanan" value="<?php echo $row['jenis_layanan']; ?>" required>

            <button type="submit">Update</button>
            <button type="button" onclick="history.back()">Kembali</button>
        </form>
    </div>
</body>
</html>
