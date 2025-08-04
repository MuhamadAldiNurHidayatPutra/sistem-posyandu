<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include_once __DIR__ . '/../config/db/database.php';
$conn = Database::getConnection();

if ($conn) {
    echo "Koneksi berhasil!";
} else {
    echo "Koneksi gagal: " . mysqli_connect_error();
}

$query = "SELECT * FROM kader_posyandu";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM kader_posyandu WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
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
    <title>Data Kader</title>
    <link rel="stylesheet" href="config/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>


    <div class="table-container">
        <h2>Data Kader</h2>
        <button class="tombol-tambah" onclick="window.location.href='input/inputkader.php'">Tambah Data</button>
        <table border="1">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kader</th>
                    <th>NIK</th>
                    <th>Alamat</th>
                    <th>Nomor HP</th>
                    <th>Tugas</th>
                    <th>Posyandu</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($result) > 0) {
                    while ($kader = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>$no</td>
                                <td>{$kader['nama_kader']}</td>
                                <td>{$kader['nik']}</td>
                                <td>{$kader['alamat']}</td>
                                <td>{$kader['nomor_hp']}</td>
                                <td>{$kader['tugas']}</td>
                                <td>{$kader['posyandu']}</td>
                                <td>
                                    <a href='edit/editkader.php?id=" . $kader['id'] . "' class='edit-btn'><i class='fas fa-edit'></i></a> | 
                                    <a href='data/datakader.php?hapus=" . $kader['id'] . "' onclick='return confirm(\"Hapus data ini?\")'><i class='fas fa-trash-alt'></i></a>
                                </td>
                            </tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='6'>Tidak ada data</td></tr>";
                }
                
                ?>
            </tbody>
        </table>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="config/js/script.js"></script>
</body>
</html>
