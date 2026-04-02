<?php
session_start();
include "koneksi.php";

$nama_lengkap= $_POST['nama'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$umur = $_POST['umur'];
$gender =$_POST['gender'];
$asal = $_POST['asal'];
$alasan = $_POST['alasan'];

$hobi = "";
if(isset($_POST['hobi1'])){
    $hobi .="Main Game, ";
}
if(isset($_POST['hobi2'])){
    $hobi .="Ngoding, ";
}
if(isset($_POST['hobi3'])){
    $hobi .="Bermain dengan kucing, ";
}

$query = "INSERT INTO anggota
(nama_lengkap, tanggal_lahir, kel_umur, jenis_kelamin, hobi, asal_daerah, alasan) VALUES ('$nama_lengkap','$tanggal_lahir','$umur','$gender','$hobi','$asal','$alasan')";
mysqli_query($koneksi, $query);
$_SESSION['Logged_in'] = true;
header("Location: design.php");
exit();
?>
