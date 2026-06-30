<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

if($_SESSION['role'] != "admin"){
    header("Location: data.php");
    exit;
}

$total = mysqli_fetch_assoc(mysqli_query($koneksi,
"SELECT COUNT(*) AS total FROM pendaftaran"))['total'];

$laki = mysqli_fetch_assoc(mysqli_query($koneksi,
"SELECT COUNT(*) AS total FROM pendaftaran WHERE gender='Laki-laki'"))['total'];

$perempuan = mysqli_fetch_assoc(mysqli_query($koneksi,
"SELECT COUNT(*) AS total FROM pendaftaran WHERE gender='Perempuan'"))['total'];

$data = mysqli_query($koneksi,"SELECT * FROM pendaftaran ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

    background-image:url('karangTARUAN.jpg');
    background-size:cover;
    background-position:center;
    background-attachment:fixed;
    margin:0;
    padding:20px;

}

body::before{

    content:"";
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(255,255,255,.55);
    z-index:-1;

}

.container-box{

    max-width:1200px;
    margin:auto;
    background:rgba(255,255,255,.9);
    border-radius:15px;
    padding:25px;
    box-shadow:0 5px 20px rgba(0,0,0,.3);

}

.logo{

    width:100px;
    display:block;
    margin:auto;

}

.card{

    border:none;
    border-radius:15px;

}

.table img{

    width:60px;
    height:60px;
    object-fit:cover;
    border-radius:10px;

}

@media(max-width:768px){

.container-box{

padding:15px;

}

.logo{

width:70px;

}

h2{

font-size:22px;

}

.table{

font-size:13px;

}

.table img{

width:45px;
height:45px;

}

.btn{

width:100%;
margin-bottom:5px;

}

}

</style>

</head>

<body>

<div class="container-box">

<img src="karangTARUAN.jpg" class="logo">

<h2 class="text-center mt-3 mb-4">

Dashboard Admin Karang Taruna

</h2>

<div class="row">

<div class="col-md-4 mb-3">

<div class="card bg-primary text-white">

<div class="card-body text-center">

<h1><?= $total ?></h1>

Total Peserta

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card bg-success text-white">

<div class="card-body text-center">

<h1><?= $laki ?></h1>

Laki-laki

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card bg-danger text-white">

<div class="card-body text-center">

<h1><?= $perempuan ?></h1>

Perempuan

</div>

</div>

</div>

</div><div class="row mb-3">

    <div class="col-md-8">

        <input
        type="text"
        id="cari"
        class="form-control"
        placeholder="🔍 Cari nama peserta..."
        onkeyup="cariData()">

    </div>

    <div class="col-md-4 text-end">

        <a href="logout.php" class="btn btn-danger">

            Logout

        </a>

    </div>

</div>

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle" id="tabelPeserta">

    <thead class="table-dark">

        <tr>

            <th>ID</th>
            <th>Nama</th>
            <th>Tanggal Lahir</th>
            <th>Agama</th>
            <th>Gender</th>
            <th>Alamat</th>
            <th>Foto</th>
            <th>Username</th>
            <th>Aksi</th>

        </tr>

    </thead>

    <tbody>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

    <td><?= $row['id']; ?></td>

    <td><?= $row['nama']; ?></td>

    <td><?= $row['ttl']; ?></td>

    <td><?= $row['agama']; ?></td>

    <td><?= $row['gender']; ?></td>

    <td><?= $row['alamat']; ?></td>

    <td>

        <?php if($row['foto']!=""){ ?>

            <img src="upload/<?= $row['foto']; ?>">

        <?php }else{ ?>

            Tidak Ada

        <?php } ?>

    </td>

    <td><?= $row['username']; ?></td>

    <td>

        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">

            Edit

        </a>

        <a href="delete.php?id=<?= $row['id']; ?>"
        class="btn btn-danger btn-sm"
        onclick="return confirm('Yakin ingin menghapus data ini?')">

            Hapus

        </a>

    </td>

</tr>

<?php } ?>

    </tbody>

</table>

</div><script>

function cariData(){

    let input = document.getElementById("cari");
    let filter = input.value.toUpperCase();

    let table = document.getElementById("tabelPeserta");
    let tr = table.getElementsByTagName("tr");

    for(let i=1;i<tr.length;i++){

        let td = tr[i].getElementsByTagName("td")[1];

        if(td){

            let txt = td.textContent || td.innerText;

            if(txt.toUpperCase().indexOf(filter)>-1){

                tr[i].style.display="";

            }else{

                tr[i].style.display="none";

            }

        }

    }

}

</script>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>