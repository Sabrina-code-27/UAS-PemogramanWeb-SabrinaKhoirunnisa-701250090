<?php
require_once __DIR__ . '/classes/Karyawan.php';
require_once __DIR__ . '/classes/Penggajian.php';

session_start();

if (!isset($_SESSION['penggajian'])) {
    $_SESSION['penggajian'] = [];
}

// PROSES HAPUS DARI LAPORAN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
    $key = $_POST['key'] ?? '';

    if (isset($_SESSION['penggajian'][$key])) {
        unset($_SESSION['penggajian'][$key]);
        $_SESSION['penggajian'] = array_values($_SESSION['penggajian']);
        $_SESSION['pesan_laporan'] = "Transaksi berhasil dihapus dari laporan!";
    }

    header("Location: laporan.php");
    exit;
}

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

function e($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

// HITUNG TOTAL LAPORAN
$totalPenggajian = count($_SESSION['penggajian']);
$totalGajiPokok = 0;
$totalTunjangan = 0;
$totalPotongan = 0;
$totalGajiBersih = 0;

foreach ($_SESSION['penggajian'] as $data) {
    $totalGajiPokok += $data['gaji_pokok'];
    $totalTunjangan += $data['tunjangan'];
    $totalPotongan += $data['potongan'];
    $totalGajiBersih += $data['gaji_bersih'];
}

$pesan = $_SESSION['pesan_laporan'] ?? '';
unset($_SESSION['pesan_laporan']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penggajian</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
<div class="container py-5">

    <div class="mb-4">
        <h2>Laporan Penggajian Karyawan</h2>
        <p>Ringkasan seluruh transaksi penggajian karyawan.</p>

        <a href="index.php" class="btn btn-secondary btn-sm">
            Kembali ke Dashboard
        </a>

        <button onclick="window.print()" class="btn btn-primary btn-sm">
            Cetak Laporan
        </button>
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="alert alert-info"><?= e($pesan) ?></div>
    <?php endif; ?>

    <!-- RINGKASAN LAPORAN -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="dashboard-card">
                <p>Total Transaksi</p>
                <h3><?= $totalPenggajian ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="dashboard-card">
                <p>Total Gaji Pokok</p>
                <h3><?= rupiah($totalGajiPokok) ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="dashboard-card">
                <p>Total Gaji Bersih</p>
                <h3><?= rupiah($totalGajiBersih) ?></h3>
            </div>
        </div>

    </div>

    <!-- RINCIAN LAPORAN -->
    <div class="card shadow-sm">
        <div class="card-header text-white"
             style="background-color:#7A1F3D;">
            Rincian Penggajian
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Karyawan</th>
                            <th>Jabatan</th>
                            <th>Gaji Pokok</th>
                            <th>Tunjangan</th>
                            <th>Potongan</th>
                            <th>Gaji Bersih</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if ($totalPenggajian > 0): ?>

                        <?php foreach ($_SESSION['penggajian'] as $i => $data): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= e($data['nama']) ?></td>
                                <td><?= e($data['jabatan']) ?></td>
                                <td><?= rupiah($data['gaji_pokok']) ?></td>
                                <td><?= rupiah($data['tunjangan']) ?></td>
                                <td><?= rupiah($data['potongan']) ?></td>
                                <td><?= rupiah($data['gaji_bersih']) ?></td>

                                <td>
                                    <a href="penggajian.php?edit=<?= $i ?>"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">

                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="key" value="<?= $i ?>">

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada data penggajian.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>

                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="3">TOTAL</td>
                            <td><?= rupiah($totalGajiPokok) ?></td>
                            <td><?= rupiah($totalTunjangan) ?></td>
                            <td><?= rupiah($totalPotongan) ?></td>
                            <td><?= rupiah($totalGajiBersih) ?></td>
                            <td></td>
                        </tr>
                    </tfoot>

                </table>
            </div>

        </div>
    </div>

</div>
</body>
</html>