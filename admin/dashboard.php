<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "../config/koneksi.php";

$jmlBerita = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM berita"));
$jmlProdi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM prodi"));
$jmlGaleri = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM galeri"));
$jmlPendaftaran = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pendaftaran"));
$jmlPesan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pesan_kontak"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<div class="sidebar">

    <h2>🎓 ADMIN</h2>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="berita.php">📰 Berita</a>
    <a href="prodi.php">🏫 Program Studi</a>
    <a href="galeri.php">🖼 Galeri</a>
    <a href="pendaftaran.php">📝 Pendaftaran</a>
<a href="pesan.php">✉ Pesan Kontak</a>
    <a href="logout.php">🚪 Logout</a>

</div>

<div class="main">

    <h1>Dashboard Admin</h1>

    <div class="cards">

        <div class="card">
            <h3>Total Berita</h3>
            <h2><?= $jmlBerita ?></h2>
        </div>

        <div class="card">
            <h3>Total Program Studi</h3>
            <h2><?= $jmlProdi ?></h2>
        </div>

        <div class="card">
            <h3>Total Galeri</h3>
            <h2><?= $jmlGaleri ?></h2>
        </div>

        <div class="card">
            <h3>Total Pendaftaran</h3>
            <h2><?= $jmlPendaftaran ?></h2>
        </div>

        <div class="card">
            <h3>Total Pesan Kontak</h3>
            <h2><?= $jmlPesan ?></h2>
        </div>

    </div>

</div>

</body>
</html>