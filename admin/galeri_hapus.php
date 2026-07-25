<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM galeri WHERE id_galeri='$id'");
$row = mysqli_fetch_assoc($data);

if(file_exists("../assets/img/".$row['foto'])){
    unlink("../assets/img/".$row['foto']);
}

mysqli_query($conn,"DELETE FROM galeri WHERE id_galeri='$id'");

echo "<script>
alert('Galeri berhasil dihapus');
window.location='galeri.php';
</script>";
?>