<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "../config/koneksi.php";

$data=mysqli_query($conn,"SELECT
pendaftaran.*,
prodi.nama_prodi

FROM pendaftaran

LEFT JOIN prodi

ON pendaftaran.pilihan_prodi=prodi.id_prodi

ORDER BY id_pendaftaran DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Data Pendaftaran</title>

<link rel="stylesheet" href="../assets/css/admin.css">

<style>

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

table{
width:100%;
border-collapse:collapse;
background:white;
box-shadow:0 5px 15px rgba(0,0,0,.08);
font-size:14px;
}

th{
background:#2563eb;
color:white;
padding:12px;
}

td{
padding:10px;
border-bottom:1px solid #ddd;
vertical-align:top;
}

tr:hover{
background:#f5f5f5;
}

.btn{
background:#dc2626;
color:white;
padding:7px 12px;
text-decoration:none;
border-radius:5px;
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

<div class="header">

<h1>Data Pendaftaran Mahasiswa</h1>

</div>

<table>

<tr>

<th>No</th>
<th>Nama</th>
<th>TTL</th>
<th>JK</th>
<th>No HP</th>
<th>Email</th>
<th>Asal Sekolah</th>
<th>Program Studi</th>
<th>Aksi</th>

</tr>

<?php

$no=1;

while($d=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++ ?></td>

<td>

<b><?= $d['nama']; ?></b>

<br>

<?= $d['alamat']; ?>

</td>

<td>

<?= $d['tempat_lahir']; ?>

<br>

<?= $d['tanggal_lahir']; ?>

</td>

<td><?= $d['jenis_kelamin']; ?></td>

<td><?= $d['no_hp']; ?></td>

<td><?= $d['email']; ?></td>

<td><?= $d['asal_sekolah']; ?></td>

<td><?= $d['nama_prodi']; ?></td>

<td>

<a
class="btn"
href="pendaftaran_hapus.php?id=<?= $d['id_pendaftaran']; ?>"
onclick="return confirm('Hapus data ini?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>