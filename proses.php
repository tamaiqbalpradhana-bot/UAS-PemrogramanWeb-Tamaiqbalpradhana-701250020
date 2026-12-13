<?php

require_once "class/Karyawan.php";
session_start();

// Memastikan data berasal dari form POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Mengambil data dari form
$nik = trim($_POST['nik'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$jabatan = $_POST['jabatan'] ?? '';
$gajiPokok = $_POST['gajiPokok'] ?? '';
$potongan = $_POST['potongan'] ?? '';

// Validasi agar NIK tidak boleh sama
foreach ($_SESSION['karyawan'] as $data) {
    if ($data['nik'] === $nik) {
        $_SESSION['pesan'] = "NIK sudah terdaftar!";
        header("Location: index.php");
        exit;
    }
}

// VALIDASI 1: Memeriksa data kosong
if ($nik === '' || $nama === '' || $jabatan === '') {
    $_SESSION['pesan'] = "Semua data karyawan wajib diisi!";
    header("Location: index.php");
    exit;
}

// VALIDASI 2: Memeriksa jabatan
if (!in_array($jabatan, ['Manager', 'Supervisor', 'Staff'], true)) {
    $_SESSION['pesan'] = "Jabatan tidak valid!";
    header("Location: index.php");
    exit;
}

// VALIDASI 3: Memeriksa nilai gaji dan potongan
if (!is_numeric($gajiPokok) || !is_numeric($potongan)
    || $gajiPokok <= 0 || $potongan < 0) {

    $_SESSION['pesan'] = "Gaji pokok atau potongan tidak valid!";
    header("Location: index.php");
    exit;
}

// Mengubah input menjadi angka
$gajiPokok = (float) $gajiPokok;
$potongan = (float) $potongan;

// Membuat OBJECT dari CLASS Karyawan
$karyawan = new Karyawan(
    $nik,
    $nama,
    $jabatan,
    $gajiPokok,
    $potongan
);

// Mengambil hasil perhitungan
$data = $karyawan->getData();

// VALIDASI 4: Potongan tidak boleh melebihi gaji kotor
if ($potongan > $data['gajiKotor']) {
    $_SESSION['pesan'] = "Potongan tidak boleh melebihi gaji kotor!";
    header("Location: index.php");
    exit;
}

// Menyimpan hasil ke SESSION
if (!isset($_SESSION['karyawan'])) {
    $_SESSION['karyawan'] = [];
}

$_SESSION['karyawan'][] = $data;

// Pesan berhasil
$_SESSION['pesan'] = "Data karyawan berhasil dihitung!";

// Kembali ke halaman utama
header("Location: index.php");
exit;

?>
