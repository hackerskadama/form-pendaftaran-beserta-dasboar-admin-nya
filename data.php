<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['id'];

$query = mysqli_query($koneksi,"SELECT * FROM pendaftaran WHERE id='$id'");
$userData = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Peserta Karang Taruna</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{

    background-image:url('karangTARUAN.jpg');
    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    background-attachment:fixed;

    min-height:100vh;

    padding:30px 15px;

}

body::before{

    content:"";
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;

    background:rgba(255,255,255,.60);

    z-index:-1;

}

.container{

    max-width:1200px;

    background:rgba(255,255,255,.90);

    border-radius:15px;

    padding:25px;

    box-shadow:0 5px 25px rgba(0,0,0,.3);

}

h3{

    text-align:center;

    font-weight:bold;

    margin-bottom:20px;

}

.table{

    font-size:14px;

}

.table th{

    white-space:nowrap;

}

.table td{

    vertical-align:middle;

}

.table img{

    width:70px;

    border-radius:8px;

}

.btn{

    margin:2px;

}

.logout{

    margin-top:20px;

}

@media(max-width:768px){

body{

    padding:15px 8px;

}

.container{

    padding:15px;

}

h3{

    font-size:22px;

}

.table{

    font-size:12px;

}

.table img{

    width:50px;

}

.btn{

    width:100%;
    margin-bottom:5px;

}

}

</style>

</head>

<body>

<div class="container">

<h3>DATA PESERTA KARANG TARUNA</h3>

<div class="table-responsive">

<table class="table table-bordered table-striped">

<thead class="table-primary">

<tr>

<th>ID</th>

<th>Nama</th>

<th>Tanggal Lahir</th>

<th>Agama</th>

<th>Gender</th>

<th>Alamat</th>

<th>Foto</th>

<th>Aksi</th>

</tr>

</thead>

<tbody> <?php if($userData){ ?>

<tr>

    <td>
        <?php echo $userData['id']; ?>
    </td>

    <td>
        <?php echo $userData['nama']; ?>
    </td>

    <td>
        <?php echo $userData['ttl']; ?>
    </td>

    <td>
        <?php echo $userData['agama']; ?>
    </td>

    <td>
        <?php echo $userData['gender']; ?>
    </td>

    <td>
        <?php echo $userData['alamat']; ?>
    </td>

    <td>

        <?php

        if($userData['foto']!=""){

        ?>

            <img
            src="upload/<?php echo $userData['foto']; ?>"
            class="img-fluid rounded">

        <?php

        }else{

            echo "<span class='text-muted'>Tidak ada foto</span>";

        }

        ?>

    </td>

    <td>

        <div class="d-grid gap-2">

            <a
            href="edit.php?id=<?php echo $userData['id']; ?>"
            class="btn btn-warning btn-sm">

            ✏ Edit

            </a>

            <a
            href="delete.php?id=<?php echo $userData['id']; ?>"
            class="btn btn-danger btn-sm"
            onclick="return confirm('Yakin ingin menghapus data ini?')">

            🗑 Hapus

            </a>

        </div>

    </td>

</tr>

<?php }else{ ?>

<tr>

<td colspan="8" class="text-center">

Tidak ada data peserta.

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<div class="logout">

<a
href="logout.php"
class="btn btn-danger">

Logout

</a>

</div>     </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>