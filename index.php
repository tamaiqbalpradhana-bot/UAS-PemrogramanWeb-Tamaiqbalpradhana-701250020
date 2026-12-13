
<?php
require_once "class/Karyawan.php";
session_start();

// Menyiapkan tempat penyimpanan data
if (!isset($_SESSION['karyawan'])) {
    $_SESSION['karyawan'] = [];
}

// Mengambil pesan notifikasi
$pesan = $_SESSION['pesan'] ?? "";
unset($_SESSION['pesan']);

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="container">

    <h1>Payroll System</h1>
    <p>Sistem Penggajian Karyawan</p>

    <?php if ($pesan != ""): ?>
        <div class="pesan">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <!-- FORM INPUT KARYAWAN -->
    <div class="card">

        <h2>Input Data Karyawan</h2>

        <form action="proses.php" method="POST">

            <label>NIK Karyawan</label>
            <input type="text" name="nik" required>

            <label>Nama Karyawan</label>
            <input type="text" name="nama" required>

            <label>Jabatan</label>
            <select name="jabatan" required>
                <option value="">-- Pilih Jabatan --</option>
                <option value="Manager">Manager</option>
                <option value="Supervisor">Supervisor</option>
                <option value="Staff">Staff</option>
            </select>

            <label>Gaji Pokok</label>
            <input type="number" name="gajiPokok"
                   min="1" required>

            <label>Potongan</label>
            <input type="number" name="potongan"
                   min="0" value="0" required>

            <button type="submit" name="hitung">
                Hitung Gaji
            </button>

        </form>

    </div>

    <!-- TABEL RIWAYAT PENGGAJIAN -->
    <div class="card">
        <h2>Riwayat Penggajian</h2>
        <div class="table-wrapper">
        <table>
            <tr>
                <th>NIK</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Gaji Pokok</th>
                <th>Tunjangan</th>
                <th>Potongan</th>
                <th>Gaji Bersih</th>
                <th>Aksi</th>
            </tr>
            <?php if (count($_SESSION['karyawan']) > 0): ?>
                <?php foreach ($_SESSION['karyawan'] as $index => $data): ?>
                    <tr>
                        <td><?= htmlspecialchars($data['nik']) ?></td>
                        <td><?= htmlspecialchars($data['nama']) ?></td>
                        <td><?= htmlspecialchars($data['jabatan']) ?></td>
                        <td><?= rupiah($data['gajiPokok']) ?></td>
                        <td><?= rupiah($data['tunjangan']) ?></td>
                        <td><?= rupiah($data['potongan']) ?></td>
                        <td><strong><?= rupiah($data['gajiBersih']) ?></strong></td>
                        <td>
                            <form action="hapus.php" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                <input type="hidden" name="index"
                                        value="<?= $index ?>">

                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align:center">
                        Belum ada data penggajian.
                    </td>
                </tr>
            <?php endif; ?>
        </table>
        </div>

    </div>

</div>

</body>
</html>
