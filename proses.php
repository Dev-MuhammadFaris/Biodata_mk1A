<?php
session_start();

// Membaca data daripada borang
$nama = $_POST['nama'];
$matrik = $_POST['matrik'];
$umur = $_POST['umur'];
$jantina = $_POST['jantina'];
$kursus = $_POST['kursus'];
$alamat = $_POST['alamat'];

// Menyimpan data
$_SESSION['nama'] = $nama;
$_SESSION['matrik'] = $matrik;
$_SESSION['umur'] = $umur;
$_SESSION['jantina'] = $jantina;
$_SESSION['kursus'] = $kursus;
$_SESSION['alamat'] = $alamat;

// Pergi ke papar.php
header("Location: papar.php");
exit();
?>