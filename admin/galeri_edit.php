<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM galeri WHERE id_galeri='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $judul = $_POST['judul'];
    $keterangan = $_POST['keterangan'];

    if($_FILES['foto']['name']!=""){

        $foto = $_FILES['foto']['name'];
        $tmp  = $_FILES['foto']['tmp_name'];

        if(file_exists("../assets/img/".$row['foto'])){
            unlink("../assets/img/".$row['foto']);
        }

        move_uploaded_file($tmp,"../assets/img/".$foto);

        mysqli_query($conn,"
        UPDATE galeri SET
        judul='$judul',
        foto='$foto',
        keterangan='$keterangan'
        WHERE id_galeri='$id'
        ");

    }else{

        mysqli_query($conn,"
        UPDATE galeri SET
        judul='$judul',
        keterangan='$keterangan'
        WHERE id_galeri='$id'
        ");

    }

    echo "<script>
    alert('Data berhasil diupdate');
    window.location='galeri.php';
    </script>";

}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Edit Galeri</title>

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
font-weight:bold;
margin-bottom:8px;

}

.form-group input,
.form-group textarea{

width:100%;
padding:12px;
border:1px solid #ccc;
border-radius:6px;

}

.preview{

width:250px;
margin:15px 0;
border-radius:8px;
border:1px solid #ddd;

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

<h1>Edit Galeri</h1>

<div class="form">

<form method="POST" enctype="multipart/form-data">

<div class="form-group">

<label>Judul</label>

<input
type="text"
name="judul"
value="<?= $row['judul']; ?>"
required>

</div>

<div class="form-group">

<label>Keterangan</label>

<textarea
name="keterangan"
rows="5"
required><?= $row['keterangan']; ?></textarea>

</div>

<div class="form-group">

<label>Foto Saat Ini</label>

<br>

<img
src="../assets/img/<?= $row['foto']; ?>"
class="preview">

</div>

<div class="form-group">

<label>Ganti Foto (Opsional)</label>

<input
type="file"
name="foto"
accept="image/*">

</div>

<button
type="submit"
name="update">

💾 Update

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