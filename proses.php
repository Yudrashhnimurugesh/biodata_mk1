<?php

session_start();

// Get data from index.php

$nama = $_POST['Name'];
$id_pelajar = $_POST['Student_ID'];
$kelas = $_POST['Class'];
$email = $_POST['Email'];
$telefon = $_POST['Phone Number'];
$jantina = $_POST['Gender'];
$alamat = $_POST['Address'];

// Save data into session

$_SESSION['Name'] = $nama;
$_SESSION['Student_ID'] = $id_pelajar;
$_SESSION['Class'] = $kelas;
$_SESSION['Email'] = $email;
$_SESSION['Phone Number'] = $telefon;
$_SESSION['Gender'] = $jantina;
$_SESSION['address'] = $alamat;

// Go to papar.php

header("Location: papar.php");
exit();

?>