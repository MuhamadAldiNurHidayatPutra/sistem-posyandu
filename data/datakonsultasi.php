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
    $sql = "DELETE FROM konsultasi WHERE id = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>
            alert('Data berhasil diperbarui!');
            window.location.href = '../dashboard.php?page=data/datakonsultasi.php';
            </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$query = "SELECT * FROM konsultasi";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Konsultasi</title>
    <link rel="stylesheet" href="config/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>

    <div class="table-container">
        <h2>Data Konsultasi</h2>
        <button class="tombol-tambah" onclick="window.location.href='input/inputkonsultasi.php'">Tambah Data</button>
        <table border="1">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Balita</th>
                    <th>Nama Dokter</th>
                    <th>Keluhan</th>
                    <th>Saran Dokter</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['tanggal_konsultasi'] . "</td>";
                        echo "<td>" . $row['nama_balita'] . "</td>";
                        echo "<td>" . $row['nama_dokter'] . "</td>";
                        echo "<td>" . $row['keluhan'] . "</td>";
                        echo "<td>" . $row['saran_dokter'] . "</td>";
                        echo "<td>
                            <a href='edit/editkonsultasi.php?id=" . $row['id'] . "' class='edit-btn'><i class='fas fa-edit'></i></a> | 
                            <a href='data/datakonsultasi.php?hapus=" . $row['id'] . "' onclick='return confirm(\"Hapus data ini?\")'><i class='fas fa-trash-alt'></i></a>
                        </td>";
                        echo "</tr>";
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
