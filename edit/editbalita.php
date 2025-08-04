<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include_once __DIR__ . '/../config/db/database.php';
$conn = Database::getConnection();

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM balita WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
    } else {
        echo "Data tidak ditemukan.";
        exit();
    }
} else {
    echo "ID tidak valid.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $nama_orang_tua = trim($_POST['nama_orang_tua']);
    $alamat = trim($_POST['alamat']);
    $nomor_kms = trim($_POST['nomor_kms']);

    if (empty($nama) || empty($tanggal_lahir) || empty($jenis_kelamin) || empty($nama_orang_tua) || empty($alamat) || empty($nomor_kms)) {
        echo "Semua field harus diisi!";
    } else {
        $sql = "UPDATE balita SET 
                    nama_balita = ?, 
                    tanggal_lahir = ?, 
                    jenis_kelamin = ?, 
                    nama_orang_tua = ?, 
                    alamat = ?, 
                    nomor_kms = ? 
                WHERE id = ?";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssssi", $nama, $tanggal_lahir, $jenis_kelamin, $nama_orang_tua, $alamat, $nomor_kms, $id);

        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
            alert('Data berhasil diperbarui!');
            window.location.href = '../dashboard.php?page=data/databalita.php';
            </script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }    
    }
    mysqli_close($conn); 
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Balita</title>
    <link rel="stylesheet" href="../config/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>

    <header>
        <div class="logo"><i class="fas fa-baby-carriage"></i> Posyandu</div>
    </header>

    <div class="input">
        <h2>Edit Data Balita</h2>
        <form action="editbalita.php?id=<?php echo $data['id']; ?>" method="POST">
            <label>Nama Balita:</label>
            <input type="text" name="nama" value="<?php echo htmlspecialchars($data['nama_balita']); ?>" required>
            
            <label>Tanggal Lahir:</label>
            <input type="date" name="tanggal_lahir" value="<?php echo $data['tanggal_lahir']; ?>" required>

            <label>Jenis Kelamin:</label>
            <select name="jenis_kelamin" required>
                <option value="laki-laki" <?php echo ($data['jenis_kelamin'] == 'laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                <option value="perempuan" <?php echo ($data['jenis_kelamin'] == 'perempuan') ? 'selected' : ''; ?>>Perempuan</option>
            </select>

            <label>Nama Orang Tua:</label>
            <input type="text" name="nama_orang_tua" value="<?php echo htmlspecialchars($data['nama_orang_tua']); ?>" required>

            <label>Alamat:</label>
            <input type="text" name="alamat" value="<?php echo htmlspecialchars($data['alamat']); ?>" required>

            <label>Nomor KMS:</label>
            <input type="text" name="nomor_kms" value="<?php echo htmlspecialchars($data['nomor_kms']); ?>" required>

            <button type="submit">Update</button>
            <button type="button" onclick="history.back()">Kembali</button>
        </form>
    </div>
    <script src="../config/js/script.js"></script>
</body>
</html>
