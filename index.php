<?php
require_once 'classes/Karyawan.php';
require_once 'classes/Penggajian.php';

session_start();

$totalKaryawan = count($_SESSION['karyawan'] ?? []);
$totalPenggajian = count($_SESSION['penggajian'] ?? []);

$totalGaji = 0;

foreach ($_SESSION['penggajian'] ?? [] as $data) {
    $totalGaji += $data['gaji_bersih'];
}

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Penggajian</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="CSS/style.css">
</head>

<body>

<div class="container py-5">

    <div class="mb-4">
        <h2>Sistem Penggajian Karyawan</h2>
        <p>Selamat datang di halaman utama aplikasi penggajian.</p>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="dashboard-card">
                <p>Total Karyawan</p>
                <h3><?= $totalKaryawan ?></h3>
                <small>Data karyawan terdaftar</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="dashboard-card">
                <p>Penggajian Diproses</p>
                <h3><?= $totalPenggajian ?></h3>
                <small>Jumlah transaksi penggajian</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="dashboard-card">
                <p>Total Gaji Bersih</p>
                <h3><?= rupiah($totalGaji) ?></h3>
                <small>Akumulasi penggajian</small>
            </div>
        </div>

    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <h5 class="mb-3">Menu Utama</h5>

            <div class="d-flex flex-wrap gap-2">
    

    <a href="karyawan.php" class="btn"
       style="background-color:#7A1F3D; color:white; border:1px solid #7A1F3D;">
        Data Karyawan
    </a>

    <a href="penggajian.php" class="btn"
       style="background-color:#7A1F3D; color:white; border:1px solid #7A1F3D;">
        Penggajian
    </a>

    <a href="laporan.php" class="btn"
       style="background-color:#7A1F3D; color:white; border:1px solid #7A1F3D;">
        Laporan Gaji
    </a>
            </div>

        </div>

    </div>

    <div class="text-center mt-5">
        <small class="text-muted">
            Sistem Penggajian Karyawan | Pemrograman Web 2
        </small>
    </div>

</div>

</body>
</html>