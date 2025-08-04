<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Posyandu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { display: flex; background: #ecf0f1; }
        aside { width: 250px; background: #34495e; color: #fff; padding: 20px; position: fixed; height: 100vh; }
        aside h2 { text-align: center; margin-bottom: 20px; font-size: 22px; }
        aside ul { list-style: none; }
        aside ul li { padding: 15px; cursor: pointer; border-radius: 5px; display: flex; align-items: center; transition: 0.3s; }
        aside ul li i { margin-right: 10px; }
        aside ul li:hover { background: #2c3e50; }
        main { margin-left: 270px; padding: 20px; width: 100%; }
        .header { display: flex; justify-content: space-between; align-items: center; padding: 20px; background: #fff; border-radius: 10px; box-shadow: 0px 4px 6px rgba(0,0,0,0.1); }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px; }
        .card { background: linear-gradient(135deg, #3498db, #2980b9); color: #fff; padding: 20px; border-radius: 10px; text-align: center; transition: 0.3s; }
        .card:hover { transform: translateY(-5px); }
        .chart-container {
        background: #fff;
        padding: 15px;
        border-radius: 10px;
        margin-top: 20px;
        text-align: center;
    }
    canvas {
        width: 100% !important;
        height: 300px !important;
    }
    .notif {
        background: #fff;
        padding: 15px;
        border-radius: 10px;
        margin-top: 20px;
        clear: both;
    }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background: #2980b9; color: #fff; }
    </style>
</head>
<body>
    <aside>
        <h2>Posyandu</h2>
        <ul>
            <li><i class="fa-solid fa-chart-line"></i> Dashboard</li>
            <li><i class="fa-solid fa-users"></i> Data Kader</li>
            <li><i class="fa-solid fa-baby"></i> Data Balita</li>
            <li><i class="fa-solid fa-user-doctor"></i> Data Dokter</li>
            <li><i class="fa-solid fa-clipboard"></i> Konsultasi</li>
            <li><i class="fa-solid fa-clock"></i> Jadwal Posyandu</li>
            <li><i class="fa-solid fa-door-open"></i> Logout</li>
        </ul>
    </aside>
    <main>
        <div class="header">
            <h1>Dashboard Posyandu</h1>
            <span><i class="fa-solid fa-user"></i> Admin</span>
        </div>
        <div class="stats">
            <div class="card"><h3>Total Balita</h3><p id="totalBalita">0</p></div>
            <div class="card"><h3>Total Kader</h3><p id="totalKader">0</p></div>
            <div class="card"><h3>Total Dokter</h3><p id="totalDokter">0</p></div>
            <div class="card"><h3>Total Posyandu</h3><p id="totalPosyandu">0</p></div>
        </div>
        <div class="chart-wrapper">
        <div class="chart-container" style="width: 48%; float: left;">
            <h3>Grafik Pertumbuhan Balita</h3>
            <canvas id="balitaChart"></canvas>
        </div>
        <div class="chart-container" style="width: 48%; float: right;">
            <h3>Grafik Konsultasi</h3>
            <canvas id="konsultasiChart"></canvas>
        </div>
        <div style="clear: both;"></div>
        </div>
        <div class="notif">
            <h3>Jadwal Posyandu Terbaru</h3>
            <table>
                <tr><th>Tanggal</th><th>Lokasi</th><th>Kegiatan</th></tr>
                <tr><td>10 Feb 2025</td><td>Posyandu Mawar</td><td>Pemeriksaan Balita</td></tr>
                <tr><td>15 Feb 2025</td><td>Posyandu Melati</td><td>Imunisasi</td></tr>
            </table>
        </div>
    </main>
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
        window.onload = function() {
            animateNumber('totalBalita', 120, 1000);
            animateNumber('totalKader', 15, 1000);
            animateNumber('totalDokter', 5, 1000);
            animateNumber('totalPosyandu', 8, 1000);
        };
        new Chart(document.getElementById('balitaChart'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [{ 
                    label: 'Balita Bertambah',
                    data: [5, 10, 8, 15, 12, 20],
                    borderColor: '#2980b9',
                    backgroundColor: 'rgba(41, 128, 185, 0.3)',
                    fill: true
                }]
            }
        });
        new Chart(document.getElementById('konsultasiChart'), {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [{ 
                    label: 'Jumlah Konsultasi',
                    data: [3, 7, 5, 8, 6, 10],
                    backgroundColor: 'rgba(231, 76, 60, 0.7)',
                    borderColor: 'rgba(231, 76, 60, 1)',
                    borderWidth: 2
                }]
            }
        });
    </script>
</body>
</html>
