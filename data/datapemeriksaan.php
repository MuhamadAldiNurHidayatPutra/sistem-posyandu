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
    $sql = "DELETE FROM pemeriksaan WHERE id = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>
            alert('Data berhasil diperbarui!');
            window.location.href = '../dashboard.php?page=data/datapemeriksaan.php';
            </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$query = "SELECT * FROM pemeriksaan";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pemeriksaan</title>
    <link rel="stylesheet" href="config/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>

    <div class="table-container">
        <h2>Data Pemeriksaan</h2>
        <button class="tombol-tambah" onclick="window.location.href='input/pemeriksaan.php'">Tambah Data</button>
        <table border="1">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Balita</th>
                    <th>Umur</th>
                    <th>Berat (kg)</th>
                    <th>Tinggi (cm)</th>
                    <th>Lingkar Kepala (cm)</th>
                    <th>Status Gizi</th>
                    <th>Imunisasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['tanggal_pemeriksaan'] . "</td>";
                        echo "<td>" . $row['nama_balita'] . "</td>";
                        echo "<td>" . $row['umur'] . " bln</td>";
                        echo "<td>" . $row['berat_badan'] . "</td>";
                        echo "<td>" . $row['tinggi_badan'] . "</td>";
                        echo "<td>" . $row['lingkar_kepala'] . "</td>";
                        echo "<td>" . $row['status_gizi'] . "</td>";
                        echo "<td>" . $row['imunisasi'] . "</td>";
                        echo "<td>
                            <a href='edit/editpemeriksaan.php?id=" . $row['id'] . "' class='edit-btn'><i class='fas fa-edit'></i></a> | 
                            <a href='data/datapemeriksaan.php?hapus=" . $row['id'] . "' onclick='return confirm(\"Hapus data ini?\")'><i class='fas fa-trash-alt'></i></a>
                        </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='9'>Tidak ada data</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="config/js/script.js"></script>

</body>
</html>
