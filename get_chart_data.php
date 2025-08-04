<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include_once __DIR__ . '/config/db/database.php';
$conn = Database::getConnection();

$response = [];

// Total Balita
$queryBalita = "SELECT COUNT(*) AS total FROM balita";
$resultBalita = $conn->query($queryBalita);
$response['totalBalita'] = $resultBalita->fetch_assoc()['total'];

// Total Kader
$queryKader = "SELECT COUNT(*) AS total FROM kader_posyandu";
$resultKader = $conn->query($queryKader);
$response['totalKader'] = $resultKader->fetch_assoc()['total'];

// Total Dokter
$queryDokter = "SELECT COUNT(*) AS total FROM dokter";
$resultDokter = $conn->query($queryDokter);
$response['totalDokter'] = $resultDokter->fetch_assoc()['total'];

// Total Posyandu
$queryPosyandu = "SELECT COUNT(*) AS total FROM posyandu";
$resultPosyandu = $conn->query($queryPosyandu);
$response['totalPosyandu'] = $resultPosyandu->fetch_assoc()['total'];

// Data jumlah balita per bulan
$queryBalitaPerBulan = "SELECT MONTH(tanggal_lahir) AS bulan, COUNT(*) AS jumlah FROM balita GROUP BY MONTH(tanggal_lahir)";
$resultBalitaPerBulan = $conn->query($queryBalitaPerBulan);

$labels = [];
$dataBalita = [];
while ($row = $resultBalitaPerBulan->fetch_assoc()) {
    $bulan = date("M", mktime(0, 0, 0, $row['bulan'], 10)); // "Jan, Feb, Mar"
    $labels[] = $bulan;
    $dataBalita[] = $row['jumlah'];
}

// Data jumlah konsultasi per bulan
$queryKonsultasi = "SELECT MONTH(tanggal_konsultasi) AS bulan, COUNT(*) AS jumlah FROM konsultasi GROUP BY MONTH(tanggal_konsultasi)";
$resultKonsultasi = $conn->query($queryKonsultasi);
$dataKonsultasi = [];
while ($row = $resultKonsultasi->fetch_assoc()) {
    $dataKonsultasi[] = $row['jumlah'];
}

$queryJadwal = "SELECT tanggal, waktu, lokasi, kegiatan, kader_bertugas FROM jadwal_posyandu LIMIT 5";
$resultJadwal = $conn->query($queryJadwal);

$dataJadwal = [];
while ($row = $resultJadwal->fetch_assoc()) {
    $dataJadwal[] = $row;
}

// Masukkan data ke response
$response['labels'] = $labels;
$response['dataBalita'] = $dataBalita;
$response['dataKonsultasi'] = $dataKonsultasi;
$response['jadwalPosyandu'] = $dataJadwal;

echo json_encode($response);
?>
