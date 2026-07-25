<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "../config/koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM prodi ORDER BY id_prodi DESC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Kelola Program Studi</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:#f4f6f9;
display:flex;
}

.sidebar{
width:240px;
background:#1e293b;
min-height:100vh;
padding:20px;
}

.sidebar h2{
color:white;
margin-bottom:25px;
}

.sidebar a{
display:block;
color:white;
padding:12px;
text-decoration:none;
border-radius:6px;
margin-bottom:5px;
}

.sidebar a:hover{
background:#2563eb;
}

.main{
flex:1;
padding:35px;
}

h1{
margin-bottom:20px;
}

.btn{
background:#16a34a;
color:white;
padding:10px 18px;
text-decoration:none;
border-radius:6px;
display:inline-block;
margin-bottom:20px;
}

table{
width:100%;
border-collapse:collapse;
background:white;
}

th{
background:#2563eb;
color:white;
padding:12px;
}

td{
padding:12px;
border-bottom:1px solid #ddd;
}

.edit{
background:orange;
padding:6px 12px;
color:white;
text-decoration:none;
border-radius:5px;
}

.hapus{
background:red;
padding:6px 12px;
color:white;
text-decoration:none;
border-radius:5px;
}

</style>

</head>

<body>

<div class="sidebar">

<h2>🎓 ADMIN</h2>

<a href="dashboard.php">Dashboard</a>
<a href="berita.php">Berita</a>
<a href="galeri.php">Galeri</a>
<a href="prodi.php">Program Studi</a>
<a href="pendaftaran.php">Pendaftaran</a>
<a href="pesan.php">✉ Pesan Kontak</a>
<a href="logout.php">Logout</a>

</div>

<div class="main">

<h1>Kelola Program Studi</h1>

<a href="prodi_tambah.php" class="btn">+ Tambah Program Studi</a>

<table>

<tr>

<th>No</th>
<th>Nama</th>
<th>Jenjang</th>
<th>Akreditasi</th>
<th>Aksi</th>

</tr>

<?php

$no=1;

while($row=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['nama_prodi'] ?></td>

<td><?= $row['jenjang'] ?></td>

<td><?= $row['akreditasi'] ?></td>

<td>

<a class="edit"
href="prodi_edit.php?id=<?= $row['id_prodi'] ?>">Edit</a>

<a class="hapus"
onclick="return confirm('Hapus data?')"
href="prodi_hapus.php?id=<?= $row['id_prodi'] ?>">Hapus</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>