<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include_once __DIR__ . '/../config/db/database.php';
$conn = Database::getConnection();

$query = "SELECT * FROM dokter";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}

if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']); 

    $sql = "DELETE FROM dokter WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt); 
        echo "<script>
            alert('Data berhasil diperbarui!');
            window.location.href = '../dashboard.php?page=data/datadokter.php';
            </script>";
        exit();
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
    <title>Data Dokter</title>
    <link rel="stylesheet" href="config/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>

    <div class="table-container">
        <h2>Data Dokter</h2>
        <button class="tombol-tambah" onclick="window.location.href='input/inputdokter.php'">Tambah Data</button>
        <table border="1">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Dokter</th>
                    <th>Spesialisasi</th>
                    <th>Nomor HP</th>
                    <th>Jadwal Konsultasi</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($result) > 0) {
                    while ($dokter = mysqli_fetch_assoc($result)) {
                        ?>
                        <tr>
                            <td><?= $no ?></td>
                            <td><?= htmlspecialchars($dokter['nama_dokter']) ?></td>
                            <td><?= htmlspecialchars($dokter['spesialisasi']) ?></td>
                            <td><?= htmlspecialchars($dokter['nomor_hp']) ?></td>
                            <td><?= htmlspecialchars($dokter['jadwal_konsultasi']) ?></td>
                            <td>
                                <a href='edit/editdokter.php?id=<?= $dokter["id"] ?>' class='edit-btn'>
                                    <i class='fas fa-edit'></i>
                                </a> | 
                                <a href='data/datadokter.php?hapus=<?= $dokter["id"] ?>' class='delete-btn' 
                                   onclick="return confirm('Anda yakin ingin menghapus data ini?')">
                                    <i class='fas fa-trash-alt'></i>
                                </a>
                            </td>
                        </tr>
                        <?php
                        $no++;
                    }
                }else {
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
