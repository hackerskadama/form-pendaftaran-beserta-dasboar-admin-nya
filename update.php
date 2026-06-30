<?php
include 'koneksi.php';

$id     = $_POST['id'];
$nama   = $_POST['nama'];
$ttl    = $_POST['ttl'];
$agama  = $_POST['agama'];
$gender = $_POST['gender'];
$alamat = $_POST['alamat'];

if($_FILES['foto']['name'] != ""){
    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];
    move_uploaded_file($tmp, "upload/".$foto);

    $query = "UPDATE pendaftaran SET nama='$nama', ttl='$ttl', agama='$agama', gender='$gender', alamat='$alamat', foto='$foto' WHERE id='$id'";
} else {
    $query = "UPDATE pendaftaran SET nama='$nama', ttl='$ttl', agama='$agama', gender='$gender', alamat='$alamat' WHERE id='$id'";
}

mysqli_query($koneksi, $query);
header("Location: data.php");
?>
