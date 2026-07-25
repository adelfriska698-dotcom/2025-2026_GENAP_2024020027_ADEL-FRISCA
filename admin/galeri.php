<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "../config/koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM galeri ORDER BY id_galeri DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Galeri</title>

<link rel="stylesheet" href="../assets/css/admin.css">

<style>

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
}

.tambah{
background:#16a34a;
color:white;
padding:10px 18px;
text-decoration:none;
border-radius:6px;
font-weight:bold;
}

.gallery{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:20px;
}

.card{
background:white;
border-radius:12px;
overflow:hidden;
box-shadow:0 5px 15px rgba(0,0,0,.1);
}

.card img{
width:100%;
height:220px;
object-fit:cover;
}

.body{
padding:18px;
}

.body h3{
margin-bottom:10px;
color:#2563eb;
}

.body p{
color:#555;
line-height:1.6;
margin-bottom:15px;
}

.btn{
padding:8px 15px;
text-decoration:none;
color:white;
border-radius:5px;
font-size:14px;
}

.edit{
background:#f59e0b;
}

.hapus{
background:#dc2626;
margin-left:5px;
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

<h1>Kelola Galeri</h1>

<a href="galeri_tambah.php" class="tambah">
+ Tambah Galeri
</a>

</div>

<div class="gallery">

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<div class="card">

<img src="../assets/img/<?= $row['foto']; ?>">

<div class="body">

<h3><?= $row['judul']; ?></h3>

<p><?= $row['keterangan']; ?></p>

<a
href="galeri_edit.php?id=<?= $row['id_galeri']; ?>"
class="btn edit">

Edit

</a>

<a
href="galeri_hapus.php?id=<?= $row['id_galeri']; ?>"
class="btn hapus"
onclick="return confirm('Hapus galeri ini?')">

Hapus

</a>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>