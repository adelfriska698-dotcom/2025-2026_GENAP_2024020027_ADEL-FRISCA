<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "../config/koneksi.php";

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM pendaftaran WHERE id_pendaftaran='$id'");

echo "<script>
alert('Data berhasil dihapus');
window.location='pendaftaran.php';
</script>";
?>