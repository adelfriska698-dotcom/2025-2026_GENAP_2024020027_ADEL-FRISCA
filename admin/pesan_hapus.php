<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "../config/koneksi.php";

$id = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM pesan_kontak WHERE id_pesan='$id'");

echo "<script>
alert('Pesan berhasil dihapus');
window.location='pesan.php';
</script>";
?>
