<?php
require_once __DIR__ . '/classes/Karyawan.php';

session_start();

if (!isset($_SESSION['karyawan'])) {
    $_SESSION['karyawan'] = [];
}

$pesan = "";

// PROSES TAMBAH, EDIT, DAN HAPUS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $aksi = $_POST['aksi'] ?? '';

    // TAMBAH KARYAWAN
    if ($aksi === 'tambah') {
        $id = trim($_POST['id'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $jabatan = trim($_POST['jabatan'] ?? '');

        if ($id === '' || $nama === '' || $jabatan === '') {
            $_SESSION['pesan'] = "Semua data wajib diisi!";
        } else {
            $duplikat = false;

            foreach ($_SESSION['karyawan'] as $k) {
                if ($k->getId() === $id) {
                    $duplikat = true;
                    break;
                }
            }

            if ($duplikat) {
                $_SESSION['pesan'] = "ID karyawan sudah digunakan!";
            } else {
                $_SESSION['karyawan'][] = new Karyawan(
                    $id, $nama, $jabatan
                );

                $_SESSION['pesan'] = "Karyawan berhasil ditambahkan!";
            }
        }
    }

    // EDIT KARYAWAN
    elseif ($aksi === 'edit') {
        $idLama = $_POST['id_lama'] ?? '';
        $id = trim($_POST['id'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $jabatan = trim($_POST['jabatan'] ?? '');

        if ($id === '' || $nama === '' || $jabatan === '') {
            $_SESSION['pesan'] = "Semua data wajib diisi!";
        } else {
            $duplikat = false;

            foreach ($_SESSION['karyawan'] as $k) {
                if ($k->getId() === $id && $id !== $idLama) {
                    $duplikat = true;
                    break;
                }
            }

            if ($duplikat) {
                $_SESSION['pesan'] = "ID karyawan sudah digunakan!";
            } else {
                foreach ($_SESSION['karyawan'] as $i => $k) {
                    if ($k->getId() === $idLama) {
                        $_SESSION['karyawan'][$i] = new Karyawan(
                            $id, $nama, $jabatan
                        );
                        break;
                    }
                }

                $_SESSION['pesan'] = "Data karyawan berhasil diperbarui!";
            }
        }
    }

    // HAPUS KARYAWAN
    elseif ($aksi === 'hapus') {
        $idHapus = $_POST['id'] ?? '';

        $_SESSION['karyawan'] = array_values(
            array_filter(
                $_SESSION['karyawan'],
                function ($k) use ($idHapus) {
                    return $k->getId() !== $idHapus;
                }
            )
        );

        $_SESSION['pesan'] = "Data karyawan berhasil dihapus!";
    }

    header("Location: karyawan.php");
    exit;
}

// AMBIL PESAN
if (isset($_SESSION['pesan'])) {
    $pesan = $_SESSION['pesan'];
    unset($_SESSION['pesan']);
}

// CARI DATA UNTUK DIEDIT
$editKaryawan = null;

if (isset($_GET['edit'])) {
    foreach ($_SESSION['karyawan'] as $k) {
        if ($k->getId() === $_GET['edit']) {
            $editKaryawan = $k;
            break;
        }
    }
}

function e($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Karyawan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="CSS/style.css">
</head>

<body>
<div class="container py-5">

    <div class="mb-4">
        <h2>Data Karyawan</h2>
        <p>Kelola data karyawan melalui halaman ini.</p>
        <a href="index.php" class="btn btn-secondary btn-sm">
            Kembali ke Dashboard
        </a>
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="alert alert-info">
            <?= e($pesan) ?>
        </div>
    <?php endif; ?>

    <!-- FORM TAMBAH DAN EDIT -->
    <div class="card shadow-sm mb-4">
        <div class="card-header text-white"
             style="background-color: #7A1F3D;">
            <?= $editKaryawan ? 'Edit Karyawan' : 'Tambah Karyawan' ?>
        </div>

        <div class="card-body">
            <form method="POST">

                <input type="hidden" name="aksi"
                    value="<?= $editKaryawan ? 'edit' : 'tambah' ?>">

                <?php if ($editKaryawan): ?>
                    <input type="hidden" name="id_lama"
                        value="<?= e($editKaryawan->getId()) ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">ID Karyawan</label>
                    <input type="text" name="id" class="form-control"
                        value="<?= $editKaryawan ? e($editKaryawan->getId()) : '' ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Karyawan</label>
                    <input type="text" name="nama" class="form-control"
                        value="<?= $editKaryawan ? e($editKaryawan->getNama()) : '' ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jabatan</label>
                    <select name="jabatan" class="form-select" required>
                        <option value="">-- Pilih Jabatan --</option>

                        <?php
                        $jabatanList = ['Direktur', 'Manager', 'Staff', 'Admin'];

                        foreach ($jabatanList as $j):
                            $selected = $editKaryawan &&
                                $editKaryawan->getJabatan() === $j
                                ? 'selected' : '';
                        ?>
                            <option value="<?= e($j) ?>" <?= $selected ?>>
                                <?= e($j) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <?= $editKaryawan ? 'Simpan Perubahan' : 'Tambah Karyawan' ?>
                </button>

                <?php if ($editKaryawan): ?>
                    <a href="karyawan.php" class="btn btn-secondary">
                        Batal
                    </a>
                <?php endif; ?>

            </form>
        </div>
    </div>

    <!-- TABEL DATA KARYAWAN -->
    <div class="card shadow-sm">
        <div class="card-header text-white"
             style="background-color: #7A1F3D;">
            Daftar Karyawan
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Karyawan</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (count($_SESSION['karyawan']) > 0): ?>
                    <?php foreach ($_SESSION['karyawan'] as $i => $k): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= e($k->getId()) ?></td>
                            <td><?= e($k->getNama()) ?></td>
                            <td><?= e($k->getJabatan()) ?></td>

                            <td>
                                <a href="karyawan.php?edit=<?= urlencode($k->getId()) ?>"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus karyawan ini?')">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id"
                                           value="<?= e($k->getId()) ?>">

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
                        <td colspan="5" class="text-center">
                            Belum ada data karyawan.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>