<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include_once __DIR__ . '/../config/db/database.php';
$conn = Database::getConnection();

if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    $sql = "DELETE FROM posyandu WHERE kode_posyandu = '$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
            alert('Data berhasil diperbarui!');
            window.location.href = '../dashboard.php?page=data/dataposyandu.php';
            </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$query = "SELECT * FROM posyandu ORDER BY kode_posyandu DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Posyandu</title>
    <link rel="stylesheet" href="config/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>

    <div class="table-container">
        <h2>Data Posyandu</h2>
        <button class="tombol-tambah" onclick="window.location.href='input/inputdataposyandu.php'">Tambah Data</button>
        <table border="1">
            <thead>
                <tr>
                    <th>Kode Posyandu</th>
                    <th>Nama Posyandu</th>
                    <th>Alamat</th>
                    <th>Nama Ketua</th>
                    <th>Nomor Telepon</th>
                    <th>Wilayah Kerja</th>
                    <th>Jadwal Pelayanan</th>
                    <th>Jenis Layanan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['kode_posyandu'] . "</td>";
                        echo "<td>" . $row['nama_posyandu'] . "</td>";
                        echo "<td>" . $row['alamat_posyandu'] . "</td>";
                        echo "<td>" . $row['nama_ketua_posyandu'] . "</td>";
                        echo "<td>" . $row['nomor_telepon_posyandu'] . "</td>";
                        echo "<td>" . $row['wilayah_kerja'] . "</td>";
                        echo "<td>" . $row['jadwal_pelayanan'] . "</td>";
                        echo "<td>" . $row['jenis_layanan'] . "</td>";
                        echo "<td>
                            <a href='edit/editposyandu.php?id=" . $row['kode_posyandu'] . "' class='edit-btn'><i class='fas fa-edit'></i></a> | 
                            <a href='data/dataposyandu.php?hapus=" . $row['kode_posyandu'] . "' onclick='return confirm(\"Hapus data ini?\")'><i class='fas fa-trash-alt'></i></a>
                        </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>Tidak ada data</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="config/js/script.js"></script>

</body>
</html>
