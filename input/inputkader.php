<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include_once __DIR__ . '/../config/db/database.php';
$conn = Database::getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_kader = $_POST['nama_kader'];
    $nik = $_POST['nik'];
    $alamat = $_POST['alamat'];
    $nomor_hp = $_POST['nomor_hp'];  
    $tugas = $_POST['tugas'];
    $posyandu = $_POST['posyandu'];

    $query = "INSERT INTO kader_posyandu (nama_kader, nik, alamat, nomor_hp, tugas, posyandu) 
              VALUES ('$nama_kader', '$nik', '$alamat', '$nomor_hp', '$tugas', '$posyandu')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
        alert('Data berhasil di simpan!');
        window.location.href = '../dashboard.php?page=data/datakader.php';
    </script>";    
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Input Data Kader</title>
    <link rel="stylesheet" href="../config/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>

    <header>
        <div class="logo"> <i class="fas fa-baby-carriage"></i> Posyandu</div>
    </header>

    <div class="input">
        <h2>Input Data Kader</h2>
        <form action="inputkader.php" method="POST">
            <label>Nama Kader :</label>
            <input type="text" name="nama_kader" placeholder="Masukkan Nama" required>

            <label>NIK :</label>
            <input type="text" name="nik" placeholder="Masukkan NIK" required>

            <label>Alamat :</label>
            <input type="text" name="alamat" placeholder="Masukkan Alamat" required>

            <label>Telpon/hp :</label>
            <input type="text" name="nomor_hp" placeholder="Masukkan No telpon" required>

            <label>Tugas :</label>
            <select name="tugas" required>
                <option value="" disabled selected>Pilih Tugas</option>
                <option value="peminbang">Peminbang</option>
                <option value="pencatat">Pencatat</option>
                <option value="pemberi">Pemberi PMT</option>
            </select>

            <label>Posyandu :</label>
            <select name="posyandu" required>
                <option value="" disabled selected>Pilih Posyandu</option>
                <?php
                // Koneksi database
                include_once __DIR__ . '/../config/db/database.php';
                $conn = Database::getConnection();

                $query = "SELECT kode_posyandu, nama_posyandu FROM posyandu";
                $result = mysqli_query($conn, $query);

                if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {

                        $kode_posyandu = htmlspecialchars($row['kode_posyandu']);
                        $nama_posyandu = htmlspecialchars($row['nama_posyandu']);
                        
                        echo "<option value='$kode_posyandu'>$nama_posyandu</option>";
                    }
                } else {
                    echo "<option value='' disabled>Error mengambil data</option>";
                }
                ?>
            </select>

            <button type="submit">Simpan</button>
            <button type="button" onclick="history.back()">Kembali</button>
        </form>
    </div>

    <script src="config/js/script.js"></script>

</body>
</html>
