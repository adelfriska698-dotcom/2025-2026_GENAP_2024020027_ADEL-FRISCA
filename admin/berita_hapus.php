<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM berita WHERE id_berita='$id'");
$row = mysqli_fetch_assoc($data);

if(file_exists("../uploads/".$row['gambar'])){

    unlink("../uploads/".$row['gambar']);

}

mysqli_query($conn,"DELETE FROM berita WHERE id_berita='$id'");

header("Location: berita.php");

?>