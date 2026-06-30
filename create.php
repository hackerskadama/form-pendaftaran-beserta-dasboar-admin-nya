<?php
include 'koneksi.php';

$nama      = $_POST['nama'];
$ttl       = $_POST['ttl'];
$agama     = $_POST['agama'];
$gender    = $_POST['gender'];
$alamat    = $_POST['alamat'];
$username  = $_POST['username'];
$password  = $_POST['password'];

$foto = $_FILES['foto']['name'];
$tmp  = $_FILES['foto']['tmp_name'];

if($foto != ""){
    move_uploaded_file($tmp, "upload/".$foto);
}

mysqli_query($koneksi, "INSERT INTO pendaftaran
(nama, ttl, agama, gender, alamat, foto, username, password)
VALUES
('$nama','$ttl','$agama','$gender','$alamat','$foto','$username','$password')");

session_start();
$_SESSION['login'] = true;

header("Location: sukses.php");
exit;
?>