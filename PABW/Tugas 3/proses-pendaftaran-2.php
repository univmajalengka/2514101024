<?php
include("koneksi.php");

if (!isset($_POST['daftar'])) {
    die("Akses dilarang...");
}

$nama     = trim($_POST['nama'] ?? '');
$alamat   = trim($_POST['alamat'] ?? '');
$jk       = $_POST['jenis_kelamin'] ?? '';
$agama    = $_POST['agama'] ?? '';
$sekolah  = trim($_POST['sekolah_asal'] ?? '');

if ($nama === '' || $alamat === '' || $jk === '' || $agama === '' || $sekolah === '') {
    header('Location: form-daftar.php?status=gagal');
    exit;
}

$sql  = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal)
         VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($db, $sql);
mysqli_stmt_bind_param($stmt, "sssss", $nama, $alamat, $jk, $agama, $sekolah);

if (mysqli_stmt_execute($stmt)) {
    header('Location: Form-daftar.php?status=sukses');
} else {
    header('Location: Form-daftar.php?status=gagal');
}
mysqli_stmt_close($stmt);
mysqli_close($db);
exit;