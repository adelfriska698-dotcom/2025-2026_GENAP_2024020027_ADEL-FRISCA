<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "../config/koneksi.php";

if(isset($_POST['simpan'])){

    $nama = $_POST['nama_prodi'];
    $jenjang = $_POST['jenjang'];
    $akreditasi = $_POST['akreditasi'];
    $deskripsi = $_POST['deskripsi'];

    mysqli_query($conn,"INSERT INTO prodi
    (nama_prodi,jenjang,akreditasi,deskripsi)
    VALUES
    ('$nama','$jenjang','$akreditasi','$deskripsi')");

    echo "<script>
    alert('Program Studi berhasil ditambahkan');
    window.location='prodi.php';
    </script>";

}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Tambah Program Studi</title>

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

<h2>Tambah Program Studi</h2>

<form method="POST">

<label>Nama Program Studi</label>

<input
type="text"
name="nama_prodi"
required>

<label>Jenjang</label>

<select name="jenjang">

<option>S1</option>
<option>S2</option>
<option>S3</option>
<option>D3</option>

</select>

<label>Akreditasi</label>

<select name="akreditasi">

<option>Unggul</option>
<option>Baik Sekali</option>
<option>Baik</option>
<option>Cukup</option>

</select>

<label>Deskripsi</label>

<textarea
name="deskripsi"
required></textarea>

<button name="simpan">

💾 Simpan

</button>

<a href="prodi.php" class="kembali">

Kembali

</a>

</form>

</div>

</body>
</html>