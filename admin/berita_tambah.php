<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "../config/koneksi.php";

if(isset($_POST['simpan'])){

    $judul=$_POST['judul'];
    $isi=$_POST['isi'];
    $tanggal=$_POST['tanggal'];

    $gambar=$_FILES['gambar']['name'];
    $tmp=$_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp,"../uploads/".$gambar);

    mysqli_query($conn,"
        INSERT INTO berita
        (judul,isi,gambar,tanggal)
        VALUES
        ('$judul','$isi','$gambar','$tanggal')
    ");

    header("Location: berita.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Tambah Berita</title>

<link rel="stylesheet" href="../assets/css/admin.css">

<style>

form{

background:white;
padding:25px;
border-radius:10px;
width:700px;

}

input,textarea{

width:100%;
padding:10px;
margin:10px 0;

}

button{

background:#16a34a;
color:white;
border:none;
padding:12px 20px;
cursor:pointer;
border-radius:6px;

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

<a href="logout.php">🚪 Logout</a>

</div>

<div class="main">

<h1>Tambah Berita</h1>

<form method="POST" enctype="multipart/form-data">

<label>Judul</label>

<input
type="text"
name="judul"
required>

<label>Isi Berita</label>

<textarea
name="isi"
rows="8"
required></textarea>

<label>Tanggal</label>

<input
type="date"
name="tanggal"
required>

<label>Gambar</label>

<input
type="file"
name="gambar"
accept="image/*"
required>

<br><br>

<button
type="submit"
name="simpan">

Simpan Berita

</button>

</form>

</div>

</body>
</html>