<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="config/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="config/js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="dashboard-container">
    <div class="stats">
        <div class="card">
            <div class="content">
                <h3>Total Balita</h3>
                <p id="totalBalita">0</p>
            </div>
            <div class="icon">
                <i class="fas fa-baby"></i>
            </div>
        </div>
        <div class="card">
            <div class="content">
                <h3>Total Kader</h3>
                <p id="totalKader">0</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
        <div class="card">
            <div class="content">
                <h3>Total Dokter</h3>
                <p id="totalDokter">0</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-md"></i>
            </div>
        </div>
        <div class="card">
            <div class="content">
                <h3>Total Posyandu</h3>
                <p id="totalPosyandu">0</p>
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

            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        fetch('get_chart_data.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('totalBalita').innerText = data.totalBalita;
                document.getElementById('totalKader').innerText = data.totalKader;
                document.getElementById('totalDokter').innerText = data.totalDokter;
                document.getElementById('totalPosyandu').innerText = data.totalPosyandu;

                if (window.balitaChartInstance) {
                    window.balitaChartInstance.destroy();
                }

                // Update grafik Pertumbuhan Balita
                const ctxBalita = document.getElementById('balitaChart').getContext('2d');
                window.balitaChartInstance = new Chart(ctxBalita, {
                    type: 'line',
                    data: {
                        labels: data.labels, // Bulan-bulan
                        datasets: [{
                            label: 'Jumlah Balita',
                            data: data.dataBalita, // Jumlah Balita per bulan
                            borderColor: 'rgba(75, 192, 192, 1)',
                            fill: false
                        }]
                    }
                });

                if (window.konsultasiChartInstance) {
                    window.konsultasiChartInstance.destroy();
                }

                // Update grafik Konsultasi
                const ctxKonsultasi = document.getElementById('konsultasiChart').getContext('2d');
                window.konsultasiChartInstance = new Chart(ctxKonsultasi, {
                    type: 'line',
                    data: {
                        labels: data.labels, // Bulan-bulan
                        datasets: [{
                            label: 'Jumlah Konsultasi',
                            data: data.dataKonsultasi, // Jumlah Konsultasi per bulan
                            borderColor: 'rgba(153, 102, 255, 1)',
                            fill: false
                        }]
                    }
                });


                // Update Tabel Jadwal Posyandu
                const jadwalTable = document.getElementById('jadwalTable').getElementsByTagName('tbody')[0];
                jadwalTable.innerHTML = ''; 

                data.jadwalPosyandu.forEach(jadwal => {
                    let row = jadwalTable.insertRow();
                    row.innerHTML = `<td>${jadwal.tanggal}</td><td>${jadwal.waktu}</td><td>${jadwal.lokasi}</td><td>${jadwal.kegiatan}</td><td>${jadwal.kader_bertugas}</td>`;
                });
            })
            .catch(error => console.error('Error fetching data:', error));
    });

    
</script>

</body>
</html>
