<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM prodi WHERE id_prodi='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama = $_POST['nama_prodi'];
    $jenjang = $_POST['jenjang'];
    $akreditasi = $_POST['akreditasi'];
    $deskripsi = $_POST['deskripsi'];

    mysqli_query($conn,"UPDATE prodi SET

        nama_prodi='$nama',
        jenjang='$jenjang',
        akreditasi='$akreditasi',
        deskripsi='$deskripsi'

        WHERE id_prodi='$id'
    ");

    echo "<script>
    alert('Data berhasil diubah');
    window.location='prodi.php';
    </script>";

}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Edit Program Studi</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:#f4f6f9;
}

.container{

width:700px;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,.15);

}

h2{

margin-bottom:25px;
color:#2563eb;

}

label{

display:block;
margin-top:15px;
margin-bottom:5px;
font-weight:bold;

}

input,select,textarea{

width:100%;
padding:12px;
border:1px solid #ccc;
border-radius:6px;
font-size:15px;

}

textarea{

height:120px;
resize:none;

}

button{

margin-top:20px;
padding:12px 20px;
background:#2563eb;
color:white;
border:none;
border-radius:6px;
cursor:pointer;

}

button:hover{

background:#1d4ed8;

}

.kembali{

margin-left:10px;
text-decoration:none;

}

</style>

</head>

<body>

<div class="container">

<h2>Edit Program Studi</h2>

<form method="POST">

<label>Nama Program Studi</label>

<input
type="text"
name="nama_prodi"
value="<?= $row['nama_prodi']; ?>"
required>

<label>Jenjang</label>

<select name="jenjang">

<option <?= $row['jenjang']=="D3"?"selected":"" ?>>D3</option>
<option <?= $row['jenjang']=="S1"?"selected":"" ?>>S1</option>
<option <?= $row['jenjang']=="S2"?"selected":"" ?>>S2</option>
<option <?= $row['jenjang']=="S3"?"selected":"" ?>>S3</option>

</select>

<label>Akreditasi</label>

<select name="akreditasi">

<option <?= $row['akreditasi']=="Unggul"?"selected":"" ?>>Unggul</option>
<option <?= $row['akreditasi']=="Baik Sekali"?"selected":"" ?>>Baik Sekali</option>
<option <?= $row['akreditasi']=="Baik"?"selected":"" ?>>Baik</option>
<option <?= $row['akreditasi']=="Cukup"?"selected":"" ?>>Cukup</option>

</select>

<label>Deskripsi</label>

<textarea name="deskripsi"><?= $row['deskripsi']; ?></textarea>

<button name="update">

💾 Update Data

</button>

<a href="prodi.php" class="kembali">

Kembali

</a>

</form>

</div>

</body>
</html>