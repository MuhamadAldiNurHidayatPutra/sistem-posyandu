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

    $query = "SELECT * FROM kader_posyandu WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $kader = mysqli_fetch_assoc($result);
    } else {
        echo "Data kader tidak ditemukan!";
        exit();
    }
}

if (isset($_POST['update'])) {
    $nama_kader = $_POST['nama_kader'];
    $nik = $_POST['nik'];
    $alamat = $_POST['alamat'];
    $nomor_hp = $_POST['nomor_hp'];
    $tugas = $_POST['tugas'];
    $posyandu = $_POST['posyandu']; 

    $update_query = "UPDATE kader_posyandu SET 
                        nama_kader = '$nama_kader', 
                        nik = '$nik', 
                        alamat = '$alamat', 
                        nomor_hp = '$nomor_hp', 
                        tugas = '$tugas', 
                        posyandu = '$posyandu' 
                    WHERE id = $id";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>
            alert('Data berhasil diperbarui!');
            window.location.href = '../dashboard.php?page=data/datakader.php';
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
    <title>Edit Data Kader</title>
    <link rel="stylesheet" href="../config/css/style.css">
</head>
<body>

    <header>
        <div class="logo"><i class="fas fa-baby-carriage"></i> Posyandu</div>
    </header>

    <div class="input">
        <h2>Edit Data Kader</h2>
        <form action="" method="POST">
            <label>Nama Kader :</label>
            <input type="text" name="nama_kader" value="<?php echo $kader['nama_kader']; ?>" required>

            <label>NIK :</label>
            <input type="text" name="nik" value="<?php echo $kader['nik']; ?>" required>

            <label>Alamat :</label>
            <input type="text" name="alamat" value="<?php echo $kader['alamat']; ?>" required>

            <label>Nomor HP :</label>
            <input type="text" name="nomor_hp" value="<?php echo $kader['nomor_hp']; ?>" required>

            <label>Tugas :</label>
            <select name="tugas" required>
                <option value="peminbang" <?php echo ($kader['tugas'] == 'peminbang') ? 'selected' : ''; ?>>Peminbang</option>
                <option value="pencatat" <?php echo ($kader['tugas'] == 'pencatat') ? 'selected' : ''; ?>>Pencatat</option>
                <option value="pemberi" <?php echo ($kader['tugas'] == 'pemberi') ? 'selected' : ''; ?>>Pemberi PMT</option>
            </select>

            <select name="posyandu" required>
            <option value="" disabled>Pilih Posyandu</option>
            <?php
            $result = mysqli_query($conn, "SELECT kode_posyandu, nama_posyandu FROM posyandu");

            while ($row = mysqli_fetch_assoc($result)) {
                $selected = ($kader['posyandu'] == $row['kode_posyandu']) ? 'selected' : '';
                echo "<option value='" . $row['kode_posyandu'] . "' $selected>" . $row['nama_posyandu'] . "</option>";
            }
            ?>
        </select>

            <button type="submit" name="update">Update</button>
            <button type="button" onclick="history.back()">Kembali</button>
        </form>
    </div>

</body>
</html>
