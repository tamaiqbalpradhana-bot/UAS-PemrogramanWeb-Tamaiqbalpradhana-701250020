
<?php
session_start();

// Memastikan permintaan berasal dari form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$index = $_POST['index'] ?? '';

if (
    $index !== '' &&
    filter_var($index, FILTER_VALIDATE_INT) !== false &&
    isset($_SESSION['karyawan'][$index])
) {
    unset($_SESSION['karyawan'][$index]);

    // Merapikan kembali nomor indeks array
    $_SESSION['karyawan'] = array_values($_SESSION['karyawan']);

    $_SESSION['pesan'] = "Data karyawan berhasil dihapus!";
} else {
    $_SESSION['pesan'] = "Data karyawan tidak ditemukan!";
}

header("Location: index.php");
exit;
