<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "../config/koneksi.php";

if(isset($_POST['simpan'])){

    $judul = $_POST['judul'];
    $keterangan = $_POST['keterangan'];

    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmp,"../assets/img/".$foto);

    mysqli_query($conn,"
    INSERT INTO galeri
    (judul,foto,keterangan)
    VALUES
    ('$judul','$foto','$keterangan')
    ");

    echo "<script>
    alert('Galeri berhasil ditambahkan');
    window.location='galeri.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Tambah Galeri</title>

<link rel="stylesheet" href="../assets/css/admin.css">

<style>

.form{

background:white;
padding:30px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,.1);

}

.form-group{

margin-bottom:18px;

}

.form-group label{

display:block;
margin-bottom:8px;
font-weight:bold;

}

.form-group input,
.form-group textarea{

width:100%;
padding:12px;
border:1px solid #ccc;
border-radius:6px;

}

button{

background:#2563eb;
color:white;
padding:12px 20px;
border:none;
border-radius:6px;
cursor:pointer;

}

button:hover{

background:#1d4ed8;

}

.kembali{

background:#6b7280;
color:white;
padding:12px 20px;
text-decoration:none;
border-radius:6px;
margin-left:10px;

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

<h1>Tambah Galeri</h1>

<div class="form">

<form method="POST" enctype="multipart/form-data">

<div class="form-group">

<label>Judul Galeri</label>

<input
type="text"
name="judul"
required>

</div>

<div class="form-group">

<label>Keterangan</label>

<textarea
name="keterangan"
rows="5"
required></textarea>

</div>

<div class="form-group">

<label>Upload Foto</label>

<input
type="file"
name="foto"
accept="image/*"
required>

</div>

<button
type="submit"
name="simpan">

💾 Simpan

</button>

<a
href="galeri.php"
class="kembali">

Kembali

</a>

</form>

</div>

</div>

</body>

</html>