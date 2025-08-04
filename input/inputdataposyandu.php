<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include_once __DIR__ . '/../config/db/database.php';
$conn = Database::getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_posyandu = $_POST['kode_posyandu'];
    $nama_posyandu = $_POST['nama_posyandu'];
    $alamat_posyandu = $_POST['alamat_posyandu'];
    $nama_ketua = $_POST['nama_ketua'];
    $nomor_telepon = $_POST['nomor_telepon'];
    $wilayah_kerja = $_POST['wilayah_kerja'];
    $jadwal_pelayanan = $_POST['jadwal_pelayanan'];
    $jenis_layanan = $_POST['jenis_layanan'];

    if (empty($kode_posyandu) || empty($nama_posyandu) ||  empty($alamat_posyandu) || empty($nama_ketua) || empty($nomor_telepon) || empty($wilayah_kerja) || empty($jadwal_pelayanan) || empty($jenis_layanan)) {
        echo "Semua field harus diisi!";
    } else {
        $query = $conn->prepare("INSERT INTO posyandu (kode_posyandu, nama_posyandu, alamat_posyandu, nama_ketua_posyandu, nomor_telepon_posyandu, wilayah_kerja, jadwal_pelayanan, jenis_layanan) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $query->bind_param("ssssssss", $kode_posyandu, $nama_posyandu, $alamat_posyandu, $nama_ketua, $nomor_telepon, $wilayah_kerja, $jadwal_pelayanan, $jenis_layanan);

        if ($query->execute()) {
            echo "<script>
            alert('Data berhasil di simpan!');
            window.location.href = '../dashboard.php?page=data/dataposyandu.php';
        </script>"; 
        } else {
            echo "Error: " . $query->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Input Data Posyandu</title>
    <link rel="stylesheet" href="../config/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>

    <header>
        <div class="logo"> <i class="fas fa-baby-carriage"></i> Posyandu</div>
    </header>

    <div class="input">
        <h2>Input Data Posyandu</h2>

        <?php if (isset($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <form id="formData" action="inputdataposyandu.php" method="POST">
            <label>Kode Posyandu :</label>
            <input type="text" name="kode_posyandu" placeholder="Masukkan Kode Posyandu" required>

            <label>Nama Posyandu :</label>
            <input type="text" name="nama_posyandu" placeholder="Masukkan Nama Posyandu" required>

            <label>Alamat Posyandu :</label>
            <input type="text" name="alamat_posyandu" placeholder="Masukkan Alamat" required>

            <label>Nama Ketua Posyandu :</label>
            <input type="text" name="nama_ketua" placeholder="Masukkan Nama Ketua" required>

            <label>Nomor Telepon Posyandu :</label>
            <input type="text" name="nomor_telepon" placeholder="Masukkan Nomor Telepon" required>

            <label>Wilayah Kerja :</label>
            <input type="text" name="wilayah_kerja" placeholder="Masukkan Wilayah Kerja" required>

            <label>Jadwal Pelayanan :</label>
            <input type="text" name="jadwal_pelayanan" placeholder="Masukkan Jadwal (Contoh: Setiap Selasa, 08.00 - 11.00)" required>

            <label>Jenis Layanan :</label>
            <textarea name="jenis_layanan" placeholder="Masukkan Jenis Layanan (Pisahkan dengan koma)" required></textarea>

            <button type="submit">Simpan</button>
            <button type="button" onclick="history.back()">Kembali</button>
        </form>
    </div>

    <script src="../config/js/script.js"></script>

</body>
</html>
