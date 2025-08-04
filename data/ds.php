<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .dashboard-container {
            padding: 20px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .card {
            background: #fff;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .chart-wrapper {
            display: flex;
            gap: 20px;
            margin-top: 20px;
        }
        .chart-container {
            flex: 1;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .notif {
            margin-top: 20px;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
<div class="dashboard-container">
            <!-- Statistik -->
            <div class="stats">
                <div class="card">
                    <h3>Total Balita</h3>
                    <p id="totalBalita">0</p>
                </div>
                <div class="card">
                    <h3>Total Kader</h3>
                    <p id="totalKader">0</p>
                </div>
                <div class="card">
                    <h3>Total Dokter</h3>
                    <p id="totalDokter">0</p>
                </div>
                <div class="card">
                    <h3>Total Posyandu</h3>
                    <p id="totalPosyandu">0</p>
                </div>
            </div>
            
            <!-- Grafik -->
            <div class="chart-wrapper">
                <div class="chart-container">
                    <h3>Grafik Pertumbuhan Balita</h3>
                    <canvas id="balitaChart"></canvas>
                </div>
                <div class="chart-container">
                    <h3>Grafik Konsultasi</h3>
                    <canvas id="konsultasiChart"></canvas>
                </div>
            </div>
            
            <!-- Jadwal Posyandu -->
            <div class="notif">
                <h3>Jadwal Posyandu Terbaru</h3>
                <table>
                    <tr><th>Tanggal</th><th>Lokasi</th><th>Kegiatan</th></tr>
                    <tr><td>10 Feb 2025</td><td>Posyandu Mawar</td><td>Pemeriksaan Balita</td></tr>
                    <tr><td>15 Feb 2025</td><td>Posyandu Melati</td><td>Imunisasi</td></tr>
                </table>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="config/js/script.js"></script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("totalBalita").innerText = 50;
            document.getElementById("totalKader").innerText = 10;
            document.getElementById("totalDokter").innerText = 5;
            document.getElementById("totalPosyandu").innerText = 3;
        });

        const ctx1 = document.getElementById('balitaChart').getContext('2d');
            new Chart(ctx1, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr'],
                    datasets: [{
                        label: 'Pertumbuhan Balita',
                        data: [10, 20, 15, 25],
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                }
            });
            
            const ctx2 = document.getElementById('konsultasiChart').getContext('2d');
            new Chart(ctx2, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr'],
                    datasets: [{
                        label: 'Jumlah Konsultasi',
                        data: [5, 15, 10, 20],
                        backgroundColor: 'rgba(255, 99, 132, 0.5)',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1
                    }]
                }
            });
        </script>
</body>
</html>