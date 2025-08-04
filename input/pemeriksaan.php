<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include_once __DIR__ . '/../config/db/database.php';
$conn = Database::getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal_pemeriksaan = $_POST['tanggal_pemeriksaan'];
    $nama_balita = $_POST['nama_balita'];
    $umur = $_POST['umur'];
    $berat_badan = $_POST['berat_badan'];
    $tinggi_badan = $_POST['tinggi_badan'];
    $lingkar_kepala = $_POST['lingkar_kepala'];
    $status_gizi = $_POST['status_gizi'];
    $imunisasi = $_POST['imunisasi'];

    if (empty($tanggal_pemeriksaan) || empty($nama_balita) || empty($umur) || empty($berat_badan) || empty($tinggi_badan) || empty($lingkar_kepala) || empty($status_gizi) || empty($imunisasi)) {
        echo "Semua field harus diisi!";
    } else {
        $query = $conn->prepare("INSERT INTO pemeriksaan (tanggal_pemeriksaan, nama_balita, umur, berat_badan, tinggi_badan, lingkar_kepala, status_gizi, imunisasi) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $query->bind_param("ssdddsss", $tanggal_pemeriksaan, $nama_balita, $umur, $berat_badan, $tinggi_badan, $lingkar_kepala, $status_gizi, $imunisasi);

        if ($query->execute()) {
            echo "<script>
            alert('Data berhasil di simpan!');
            window.location.href = '../dashboard.php?page=data/datapemeriksaan.php';
            </script>";
            exit();
        } else {
            echo "Error: " . $query->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Input Data Pemeriksaan</title>
    <link rel="stylesheet" href="../config/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>

    <header>
        <div class="logo"> <i class="fas fa-stethoscope"></i> Posyandu</div>
    </header>

    <div class="input">
        <h2>Input Data Pemeriksaan</h2>
        <form action="pemeriksaan.php" method="POST">
            <label>Tanggal Pemeriksaan :</label>
            <input type="date" name="tanggal_pemeriksaan" required>

            <label>Nama Balita :</label>
            <select name="nama_balita" required>
                <option value="" disabled selected>Pilih Balita</option>
                <?php
                include_once __DIR__ . '/../config/db/database.php';
                $conn = Database::getConnection();

                $result = mysqli_query($conn, "SELECT nama_balita FROM balita");

                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<option value='" . $row['nama_balita'] . "'>" . $row['nama_balita'] . "</option>";
                }
                ?>
            </select>
            
            <label>Umur :</label>
            <input type="number" name="umur" placeholder="Masukkan Umur (bulan)" required>
            
            <label>Berat Badan (kg) :</label>
            <input type="number" step="0.1" name="berat_badan" placeholder="Masukkan Berat Badan" required>

            <label>Tinggi Badan (cm) :</label>
            <input type="number" step="0.1" name="tinggi_badan" placeholder="Masukkan Tinggi Badan" required>

            <label>Lingkar Kepala (cm) :</label>
            <input type="number" step="0.1" name="lingkar_kepala" placeholder="Masukkan Lingkar Kepala" required>

            <label>Status Gizi :</label>
            <select name="status_gizi" required>
                <option value="Gizi Baik">Gizi Baik</option>
                <option value="Gizi Kurang">Gizi Kurang</option>
                <option value="Gizi Buruk">Gizi Buruk</option>
            </select>

            <label>Imunisasi :</label>
            <select name="imunisasi" required>
                <option value="BCG">BCG</option>
                <option value="DPT">DPT</option>
                <option value="Polio">Polio</option>
                <option value="Campak">Campak</option>
            </select>

            <button type="submit">Simpan</button>
            <button type="button" onclick="history.back()">Kembali</button>
        </form>
    </div>

    <script src="../config/js/script.js"></script>

</body>
</html>