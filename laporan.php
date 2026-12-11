<?php
require_once __DIR__ . '/classes/Karyawan.php';
require_once __DIR__ . '/classes/Penggajian.php';

session_start();

if (!isset($_SESSION['karyawan'])) {
    $_SESSION['karyawan'] = [];
}
if (!isset($_SESSION['penggajian'])) {
    $_SESSION['penggajian'] = [];
}

function hitungTunjangan($jabatan) {
    switch ($jabatan) {
        case 'Direktur': return 2000000;
        case 'Manager':  return 1500000;
        case 'Staff':    return 750000;
        case 'Admin':    return 500000;
        default:         return 0;
    }
}

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

function e($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

// PROSES TAMBAH, EDIT, DAN HAPUS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'hapus') {
        $key = $_POST['key'] ?? '';

        if (isset($_SESSION['penggajian'][$key])) {
            unset($_SESSION['penggajian'][$key]);
            $_SESSION['penggajian'] = array_values($_SESSION['penggajian']);
            $_SESSION['pesan_penggajian'] = "Transaksi berhasil dihapus!";
        }
    }

    elseif ($aksi === 'simpan') {
        $key = $_POST['key'] ?? '';
        $idKaryawan = $_POST['id_karyawan'] ?? '';
        $gajiPokok = $_POST['gaji_pokok'] ?? '';
        $potongan = $_POST['potongan'] ?? '';

        if ($idKaryawan === '' || $gajiPokok === '' || $potongan === '') {
            $_SESSION['pesan_penggajian'] = "Semua kolom wajib diisi!";
        } elseif (!is_numeric($gajiPokok) || !is_numeric($potongan)) {
            $_SESSION['pesan_penggajian'] = "Gaji dan potongan harus berupa angka!";
        } elseif ($gajiPokok <= 0 || $potongan < 0) {
            $_SESSION['pesan_penggajian'] = "Gaji harus lebih dari 0 dan potongan tidak boleh negatif!";
        } else {
            $karyawanDipilih = null;

            foreach ($_SESSION['karyawan'] as $k) {
                if ($k->getId() === $idKaryawan) {
                    $karyawanDipilih = $k;
                    break;
                }
            }

            if (!$karyawanDipilih) {
                $_SESSION['pesan_penggajian'] = "Karyawan tidak ditemukan!";
            } else {
                $jabatan = $karyawanDipilih->getJabatan();
                $tunjangan = hitungTunjangan($jabatan);
                $objekGaji = new Penggajian(
                    (float)$gajiPokok,
                    $tunjangan,
                    (float)$potongan
                );

                $gajiBersih = $objekGaji->hitungGajiBersih();

                if ($gajiBersih < 0) {
                    $_SESSION['pesan_penggajian'] = "Potongan tidak boleh melebihi total gaji!";
                } else {
                    $data = [
                        'id_karyawan' => $karyawanDipilih->getId(),
                        'nama' => $karyawanDipilih->getNama(),
                        'jabatan' => $jabatan,
                        'gaji_pokok' => (float)$gajiPokok,
                        'tunjangan' => $tunjangan,
                        'potongan' => (float)$potongan,
                        'gaji_bersih' => $gajiBersih,
                        'status' => $objekGaji->getStatus()
                    ];

                    if ($key !== '' && isset($_SESSION['penggajian'][$key])) {
                        $_SESSION['penggajian'][$key] = $data;
                        $_SESSION['pesan_penggajian'] = "Transaksi berhasil diperbarui!";
                    } else {
                        $_SESSION['penggajian'][] = $data;
                        $_SESSION['pesan_penggajian'] = "Penggajian berhasil ditambahkan!";
                    }
                }
            }
        }
    }

    header("Location: penggajian.php");
    exit;
}

// PESAN
$pesan = $_SESSION['pesan_penggajian'] ?? '';
unset($_SESSION['pesan_penggajian']);

// DATA YANG AKAN DIEDIT
$editData = null;
$editKey = '';

if (isset($_GET['edit'])) {
    $editKey = (string)$_GET['edit'];

    if (isset($_SESSION['penggajian'][$editKey])) {
        $editData = $_SESSION['penggajian'][$editKey];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penggajian Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
<div class="container py-5">

    <div class="mb-4">
        <h2>Penggajian Karyawan</h2>
        <p>Kelola transaksi dan perhitungan gaji karyawan.</p>
        <a href="index.php" class="btn btn-secondary btn-sm">Kembali ke Dashboard</a>
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="alert alert-info"><?= e($pesan) ?></div>
    <?php endif; ?>

    <!-- FORM PENGGAJIAN -->
    <div class="card shadow-sm mb-4">
        <div class="card-header text-white" style="background-color:#7A1F3D;">
            <?= $editData ? 'Edit Penggajian' : 'Input Penggajian' ?>
        </div>

        <div class="card-body">
            <?php if (count($_SESSION['karyawan']) > 0): ?>
            <form method="POST">
                <input type="hidden" name="aksi" value="simpan">
                <input type="hidden" name="key" value="<?= e($editKey) ?>">

                <div class="mb-3">
                    <label class="form-label">Pilih Karyawan</label>
                    <select name="id_karyawan" class="form-select" required>
                        <option value="">-- Pilih Karyawan --</option>
                        <?php foreach ($_SESSION['karyawan'] as $k): ?>
                            <option value="<?= e($k->getId()) ?>"
                                <?= $editData && $editData['id_karyawan'] === $k->getId() ? 'selected' : '' ?>>
                                <?= e($k->getNama()) ?> - <?= e($k->getJabatan()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gaji Pokok (Rp)</label>
                    <input type="number" name="gaji_pokok" class="form-control"
                        min="1" step="1" required
                        value="<?= $editData ? e($editData['gaji_pokok']) : '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Potongan (Rp)</label>
                    <input type="number" name="potongan" class="form-control"
                        min="0" step="1" required
                        value="<?= $editData ? e($editData['potongan']) : '0' ?>">
                </div>

                <button type="submit" class="btn btn-primary">
                    <?= $editData ? 'Simpan Perubahan' : 'Proses Penggajian' ?>
                </button>

                <?php if ($editData): ?>
                    <a href="penggajian.php" class="btn btn-secondary">Batal</a>
                <?php endif; ?>
            </form>
            <?php else: ?>
                <div class="alert alert-warning mb-0">
                    Tambahkan data karyawan terlebih dahulu sebelum memproses penggajian.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- TABEL PENGGAJIAN -->
    <div class="card shadow-sm">
        <div class="card-header text-white" style="background-color:#7A1F3D;">
            Daftar Penggajian
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th>Potongan</th>
                        <th>Gaji Bersih</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (count($_SESSION['penggajian']) > 0): ?>
                    <?php foreach ($_SESSION['penggajian'] as $i => $data): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= e($data['nama']) ?></td>
                        <td><?= e($data['jabatan']) ?></td>
                        <td><?= rupiah($data['gaji_pokok']) ?></td>
                        <td><?= rupiah($data['tunjangan']) ?></td>
                        <td><?= rupiah($data['potongan']) ?></td>
                        <td><?= rupiah($data['gaji_bersih']) ?></td>
                        <td><?= e($data['status']) ?></td>
                        <td>
                            <a href="penggajian.php?edit=<?= $i ?>"
                               class="btn btn-warning btn-sm">Edit</a>

                            <form method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="key" value="<?= $i ?>">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center">Belum ada transaksi penggajian.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>