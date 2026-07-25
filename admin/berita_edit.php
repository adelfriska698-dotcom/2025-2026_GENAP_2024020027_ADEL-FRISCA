<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM berita WHERE id_berita='$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {

    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = $_POST['tanggal'];

    if ($_FILES['gambar']['name'] != "") {

        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];

        move_uploaded_file($tmp, "../uploads/" . $gambar);

        mysqli_query($conn, "
            UPDATE berita SET
            judul='$judul',
            isi='$isi',
            gambar='$gambar',
            tanggal='$tanggal'
            WHERE id_berita='$id'
        ");

    } else {

        mysqli_query($conn, "
            UPDATE berita SET
            judul='$judul',
            isi='$isi',
            tanggal='$tanggal'
            WHERE id_berita='$id'
        ");

    }

    header("Location: berita.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Berita</title>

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

background:#2563eb;
color:white;
border:none;
padding:12px 20px;
border-radius:6px;
cursor:pointer;

}

img{

margin-top:10px;
border-radius:8px;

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

<h1>Edit Berita</h1>

<form method="POST" enctype="multipart/form-data">

<label>Judul</label>

<input
type="text"
name="judul"
value="<?= $row['judul']; ?>"
required>

<label>Isi</label>

<textarea
name="isi"
rows="8"
required><?= $row['isi']; ?></textarea>

<label>Tanggal</label>

<input
type="date"
name="tanggal"
value="<?= $row['tanggal']; ?>"
required>

<label>Gambar Sekarang</label>

<br>

<img
src="../uploads/<?= $row['gambar']; ?>"
width="250">

<br><br>

<label>Ganti Gambar (opsional)</label>

<input
type="file"
name="gambar"
accept="image/*">

<br><br>

<button
type="submit"
name="update">

Update Berita

</button>

</form>

</div>

</body>

</html>