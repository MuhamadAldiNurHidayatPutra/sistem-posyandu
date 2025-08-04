<?php
    session_start();

    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit();
    }

    include_once __DIR__ . '/config/db/database.php';
    $conn = Database::getConnection();

    $queryBalita = "SELECT COUNT(*) AS total FROM balita";
    $queryKader = "SELECT COUNT(*) AS total FROM kader_posyandu";
    $queryDokter = "SELECT COUNT(*) AS total FROM dokter";
    $queryPosyandu = "SELECT COUNT(*) AS total FROM posyandu";
    $queryBalitaPerBulan = "SELECT MONTH(tanggal_lahir) AS bulan, COUNT(*) AS jumlah FROM balita GROUP BY MONTH(tanggal_lahir)";
    $queryKonsultasi = "SELECT MONTH(tanggal_konsultasi) AS bulan, COUNT(*) AS jumlah FROM konsultasi GROUP BY MONTH(tanggal_konsultasi)";
    $queryJadwal = "SELECT tanggal, waktu, lokasi, kegiatan, kader_bertugas FROM jadwal_posyandu LIMIT 5";

    $totalBalita = $conn->query($queryBalita)->fetch_assoc()['total'];
    $totalKader = $conn->query($queryKader)->fetch_assoc()['total'];
    $totalDokter = $conn->query($queryDokter)->fetch_assoc()['total'];
    $totalPosyandu = $conn->query($queryPosyandu)->fetch_assoc()['total'];

    $resultBalitaPerBulan = $conn->query($queryBalitaPerBulan);
    $labels = [];
    $dataBalita = [];
    while ($row = $resultBalitaPerBulan->fetch_assoc()) {
        $bulan = date("M", mktime(0, 0, 0, $row['bulan'], 10)); 
        $labels[] = $bulan;
        $dataBalita[] = $row['jumlah'];
    }

    $resultKonsultasi = $conn->query($queryKonsultasi);
    $dataKonsultasi = [];
    while ($row = $resultKonsultasi->fetch_assoc()) {
        $dataKonsultasi[] = $row['jumlah'];
    }

    $resultJadwal = $conn->query($queryJadwal);
    $dataJadwal = [];
    while ($row = $resultJadwal->fetch_assoc()) {
        $dataJadwal[] = $row;
    }
    
    $username = $_SESSION['user'];
    $role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Posyandu</title>
    <link rel="stylesheet" href="config/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">           
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="config/js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Header -->
    <header>
        <button class="sidebar-toggle" onclick="toggleSidebar()" id="toggle">☰</button>
        <div class="user-info">
            <i class="fas fa-user"></i> <?php echo ucfirst($username); ?> (<?php echo ucfirst($role); ?>)
        </div>
    </header>

    <!-- Sidebar -->
    <aside id="sidebar">
        <div class="logo"><i class="fas fa-baby-carriage"></i> Posyandu</div>
        <nav>
            <ul>
                <li class="master-title">Master</li>
                <li><a href="#" data-page="dashboard"><i class="fa-solid fa-chart-line"></i>Dashboard</a></li>

                <?php if ($role == "admin") { ?>
                    <li><a href="#" data-page="data/dataposyandu.php"><i class="fa-solid fa-database"></i>Data Posyandu</a></li>
                    <li><a href="#" data-page="data/datakader.php"><i class="fa-solid fa-users"></i>Data Kader</a></li>
                    <li><a href="#" data-page="data/databalita.php"><i class="fa-solid fa-baby"></i>Data Balita</a></li>
                    <li><a href="#" data-page="data/datadokter.php"><i class="fa-solid fa-user-doctor"></i>Data Dokter</a></li>
                <?php } ?>

                <li class="master-title">Transaksi</li>

                <?php if ($role == "kader" || $role == "dokter" || $role == "admin") { ?>
                    <li><a href="#" data-page="data/datakonsultasi.php"><i class="fa-regular fa-clipboard"></i>Konsultasi</a></li>
                <?php } ?>

                <?php if ($role == "dokter") { ?>
                    <li><a href="#" data-page="data/databalita.php"><i class="fa-solid fa-baby"></i>Data Balita</a></li>
                <?php } ?>

                <?php if ($role == "kader" || $role == "admin") { ?>
                    <li><a href="#" data-page="data/datapemeriksaan.php"><i class="fa-solid fa-head-side-mask"></i>Pemeriksaan</a></li>
                <?php } ?>

                <?php if ($role == "admin") { ?>
                    <li><a href="#" data-page="data/datajadwalposyandu.php"><i class="fa-solid fa-clock"></i>Jadwal Posyandu</a></li>
                <?php } ?>

                <li><a href="logout.php" id="logout-link"><i class="fa-solid fa-door-open"></i>Logout</a></li>
            </ul>
        </nav>
    </aside>
    
    <header id="main-header">
        <!-- Header baru (breadcrumb) -->
        <div class="header-breadcrumb">
            <a id="breadcrumb-dashboard">Dashboard</a><span id="breadcrumb-active"></span>
        </div>
    </header>

    <div id="dc" class="dashboard-container">
        <div class="stats">
            <div class="card">
                <div class="content">
                    <h3>Total Balita</h3>
                    <p id="totalBalita" class="counter" data-count="<?php echo $totalBalita; ?>">0</p>
                </div>
                <div class="icon">
                    <i class="fas fa-baby"></i>
                </div>
            </div>
            <div class="card">
                <div class="content">
                    <h3>Total Kader</h3>
                    <p id="totalKader" class="counter" data-count="<?php echo $totalKader; ?>">0</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="card">
                <div class="content">
                    <h3>Total Dokter</h3>
                    <p id="totalDokter" class="counter" data-count="<?php echo $totalDokter; ?>">0</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-md"></i>
                </div>
            </div>
            <div class="card">
                <div class="content">
                    <h3>Total Posyandu</h3>
                    <p id="totalPosyandu" class="counter" data-count="<?php echo $totalPosyandu; ?>">0</p>
                </div>
                <div class="icon">
                    <i class="fas fa-hospital-alt"></i>
                </div>
            </div>
        </div>

        <div class="chart-wrapper">
            <div class="chart-container" style="width: 50%; float: left;">
                <h3>Grafik Pertumbuhan Balita</h3>
                <canvas id="balitaChart"></canvas>
            </div>
            <div class="chart-container" style="width: 50%; float: right;">
                <h3>Grafik Konsultasi</h3>
                <canvas id="konsultasiChart"></canvas>
            </div>
            <div style="clear: both;"></div>
        </div>

        <div class="notif" id="jadwalPosyandu">
            <h3>Jadwal Posyandu Terbaru</h3>
            <table id="jadwalTable">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Lokasi</th>
                        <th>Kegiatan</th>
                        <th>Kader Bertugas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataJadwal as $jadwal): ?>
                    <tr>
                        <td><?php echo $jadwal['tanggal']; ?></td>
                        <td><?php echo $jadwal['waktu']; ?></td>
                        <td><?php echo $jadwal['lokasi']; ?></td>
                        <td><?php echo $jadwal['kegiatan']; ?></td>
                        <td><?php echo $jadwal['kader_bertugas']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Main Content -->
    <main id="content">

    </main>

    <?php
        $page = isset($_GET['page']) ? $_GET['page'] : '';

        if ($page) {
            echo "<script>
                $(document).ready(function(){
                    $('.dashboard-container').hide(); // Sembunyikan dashboard
                    $('#content').show().load('$page'); // Load halaman ke content
                });
            </script>";
        }
    ?>

    <script>
        function animateNumber(id, end, duration) {
        let obj = document.getElementById(id);
        let start = 0;
        let step = end / (duration / 10);
        let timer = setInterval(() => {
            start += step;
            obj.textContent = Math.floor(start);
            if (start >= end) {
                obj.textContent = end;
                clearInterval(timer);
            }
        }, 10);
    }

    window.addEventListener("load", function () {
        document.querySelectorAll(".counter").forEach(counter => {
            let count = parseInt(counter.getAttribute("data-count"));
            animateNumber(counter.id, count, 1000);
        });
    });

        const ctxBalita = document.getElementById('balitaChart').getContext('2d');
        new Chart(ctxBalita, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [{
                    label: 'Jumlah Balita',
                    data: <?php echo json_encode($dataBalita); ?>,
                    borderColor: 'rgba(75, 192, 192, 1)',
                    fill: false
                }]
            }
        });

        // Update Grafik Konsultasi
        const ctxKonsultasi = document.getElementById('konsultasiChart').getContext('2d');
        new Chart(ctxKonsultasi, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [{
                    label: 'Jumlah Konsultasi',
                    data: <?php echo json_encode($dataKonsultasi); ?>,
                    borderColor: 'rgba(255, 99, 132, 1)',
                    fill: false
                }]
            }
        });
    </script>

</body>
</html>
