<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include_once __DIR__ . '/../config/db/database.php';
$conn = Database::getConnection();

if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']); 

    $sql = "DELETE FROM jadwal_posyandu WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt); 
        echo "<script>
            alert('Data berhasil diperbarui!');
            window.location.href = '../dashboard.php?page=data/datajadwalposyandu.php';
            </script>";
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$sql = "SELECT * FROM jadwal_posyandu ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>


    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Jadwal Posyandu</title>
    <link rel="stylesheet" href="config/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">


    <div class="table-container">
        <h2>Data Jadwal Posyandu</h2>
        <button class="tombol-tambah" onclick="window.location.href='input/inputjadwalposyandu.php'">Tambah Data</button>
        
        <table border="1">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Lokasi</th>
                    <th>Kegiatan</th>
                    <th>Kader</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                        <td><?= $row['waktu']; ?></td>
                        <td><?= $row['lokasi']; ?></td>
                        <td><?= $row['kegiatan']; ?></td>
                        <td><?= $row['kader_bertugas']; ?></td>
                        <td>
                            <a href='edit/editjadwalposyandu.php?id=<?= $row["id"] ?>' class='edit-btn'><i class='fas fa-edit'></i></a> | 
                            <a href='data/datajadwalposyandu.php?hapus=<?= $row["id"] ?>' class='delete-btn' 
                                   onclick="return confirm('Anda yakin ingin menghapus data ini?')">
                                    <i class='fas fa-trash-alt'></i>
                                </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="config/js/script.js"></script>
