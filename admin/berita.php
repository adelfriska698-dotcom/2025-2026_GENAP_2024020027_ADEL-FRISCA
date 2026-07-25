<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "../config/koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM berita ORDER BY id_berita DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<title>Kelola Berita</title>

<link rel="stylesheet" href="../assets/css/admin.css">

<style>

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
background:white;
}

table th{
background:#2563eb;
color:white;
padding:12px;
}

table td{
padding:10px;
border:1px solid #ddd;
text-align:center;
}

img{
border-radius:5px;
}

.btn{
padding:8px 14px;
text-decoration:none;
border-radius:5px;
color:white;
}

.tambah{
background:#16a34a;
}

.edit{
background:#f59e0b;
}

.hapus{
background:#dc2626;
}

</style>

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

<h1>Kelola Berita</h1>

<br>

<a href="berita_tambah.php" class="btn tambah">
+ Tambah Berita
</a>

<table>

<tr>

<th>No</th>

<th>Gambar</th>

<th>Judul</th>

<th>Tanggal</th>

<th>Aksi</th>

</tr>

<?php

$no=1;

while($row=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td>

<img
src="../uploads/<?= $row['gambar']; ?>"
width="120">

</td>

<td><?= $row['judul']; ?></td>

<td><?= $row['tanggal']; ?></td>

<td>

<a
class="btn edit"
href="berita_edit.php?id=<?= $row['id_berita']; ?>">

Edit

</a>

<a
class="btn hapus"
onclick="return confirm('Yakin ingin menghapus berita ini?')"
href="berita_hapus.php?id=<?= $row['id_berita']; ?>">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>