<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM pendaftaran WHERE username='$username' AND password='$password'");

if(mysqli_num_rows($query) > 0){

    $data = mysqli_fetch_assoc($query);

    $_SESSION['login'] = true;
    $_SESSION['id'] = $data['id'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['role'] = $data['role'];

    if($data['role'] == "admin"){

        header("Location: admin.php");

    }else{

        header("Location: data.php");

    }

    exit;

}else{

    echo "<script>
            alert('Username atau Password salah!');
            window.location='login.php';
          </script>";

}
?>