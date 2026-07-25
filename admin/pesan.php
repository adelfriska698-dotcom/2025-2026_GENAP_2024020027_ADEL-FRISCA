<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "../config/koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM pesan_kontak ORDER BY id_pesan DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Pesan Kontak</title>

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

<h1>Pesan dari Formulir Kontak</h1>

</div>

<table>

<tr>

<th>No</th>
<th>Nama</th>
<th>Email</th>
<th>Pesan</th>
<th>Tanggal</th>
<th>Aksi</th>

</tr>

<?php

$no = 1;

while ($d = mysqli_fetch_assoc($data)) {

?>

<tr>

<td><?= $no++ ?></td>
<td><?= htmlspecialchars($d['nama']); ?></td>
<td><?= htmlspecialchars($d['email']); ?></td>
<td><?= nl2br(htmlspecialchars($d['pesan'])); ?></td>
<td><?= $d['created_at']; ?></td>

<td>
<a
class="btn"
href="pesan_hapus.php?id=<?= $d['id_pesan']; ?>"
onclick="return confirm('Hapus pesan ini?')">
Hapus
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>
