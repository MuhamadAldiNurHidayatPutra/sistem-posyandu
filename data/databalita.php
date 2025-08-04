<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include_once __DIR__ . '/../config/db/database.php';
$conn = Database::getConnection();

$query = "SELECT * FROM balita";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM balita WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
            alert('Data berhasil diperbarui!');
            window.location.href = '../dashboard.php?page=data/databalita.php';
            </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>



    <title>Data Balita</title>
    <link rel="stylesheet" href="config/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">


    <div class="table-container">
        <h2>Data Balita</h2>
        <button class="tombol-tambah" onclick="window.location.href='input/inputbalita.php'">Tambah Data</button>
        <table border="1">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Tanggal Lahir</th>
                    <th>Jenis Kelamin</th>
                    <th>Nama Orang Tua</th>
                    <th>Alamat</th>
                    <th>Nomor KMS</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($result) > 0) {
                    while ($balita = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>$no</td>
                                <td>".htmlspecialchars($balita['nama_balita'])."</td>
                                <td>{$balita['tanggal_lahir']}</td>
                                <td>{$balita['jenis_kelamin']}</td>
                                <td>".htmlspecialchars($balita['nama_orang_tua'])."</td>
                                <td>".htmlspecialchars($balita['alamat'])."</td>
                                <td>{$balita['nomor_kms']}</td>
                                <td>
                                    <a href='edit/editbalita.php?id=" . $balita['id'] . "' class='edit-btn'><i class='fas fa-edit'></i></a> | 
                                    <a href='data/databalita.php?hapus=" . $balita['id'] . "' onclick='return confirm(\"Hapus data ini?\")'><i class='fas fa-trash-alt'></i></a>
                                </td>
                            </tr>";
                        $no++;
                    }
                    mysqli_close($conn); 
                }else {
                    echo "<tr><td colspan='6'>Tidak ada data</td></tr>";
                }
                
                ?>
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="config/js/script.js"></script>

