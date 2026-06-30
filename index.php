<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Karang Taruna</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background-image:url('karangTARUAN.jpg');
            background-size:cover;
            background-position:center;
            background-repeat:no-repeat;
            background-attachment:fixed;
            margin:0;
            padding:40px 15px;
            min-height:100vh;
        }

        body::before{
            content:"";
            position:fixed;
            top:0;
            left:0;
            right:0;
            bottom:0;
            background:rgba(255,255,255,.55);
            z-index:-1;
        }

        .card{
            width:100%;
            max-width:650px;
            margin:auto;
            border-radius:15px;
            background:rgba(255,255,255,.88);
            backdrop-filter:blur(8px);
            box-shadow:0 5px 20px rgba(0,0,0,.35);
        }

        .logo{
            width:140px;
            display:block;
            margin:20px auto 10px;
        }

        .card-header{
            font-weight:bold;
            font-size:1.4rem;
            text-align:center;
        }

        label{
            font-weight:600;
        }

        .btn-success{
            width:100%;
            font-weight:bold;
        }

        @media (max-width:768px){

            body{
                padding:20px 10px;
            }

            .card{
                max-width:100%;
                border-radius:12px;
            }

            .logo{
                width:90px;
            }

            h3{
                font-size:22px;
            }

            label{
                font-size:14px;
            }

            .form-control,
            .form-select{
                font-size:14px;
            }

            .btn{
                width:100%;
            }

        }

    </style>

</head>

<body>

<div class="card shadow-lg">

    <div class="text-center">
        <img src="karangTARUAN.jpg" class="logo">
    </div>

    <div class="card-header bg-primary text-white">
        <h3>Pendaftaran Karang Taruna</h3>
    </div>

    <div class="card-body">

        <form action="create.php" method="POST" enctype="multipart/form-data">            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       placeholder="Masukkan nama lengkap"
                       required>
            </div>

            <div class="mb-3">
                <label>Tanggal Lahir</label>
                <input type="date"
                       name="ttl"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Agama</label>
                <select name="agama" class="form-select" required>
                    <option value="">-- Pilih Agama --</option>
                    <option>Islam</option>
                    <option>Kristen</option>
                    <option>Katolik</option>
                    <option>Hindu</option>
                    <option>Budha</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="d-block mb-2">Gender</label>

                <div class="form-check">
                    <input class="form-check-input"
                           type="radio"
                           name="gender"
                           id="laki"
                           value="Laki-laki"
                           required>

                    <label class="form-check-label" for="laki">
                        Laki-laki
                    </label>
                </div>

                <div class="form-check">
                    <input class="form-check-input"
                           type="radio"
                           name="gender"
                           id="perempuan"
                           value="Perempuan">

                    <label class="form-check-label" for="perempuan">
                        Perempuan
                    </label>
                </div>

            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea
                    name="alamat"
                    rows="3"
                    class="form-control"
                    placeholder="Masukkan alamat lengkap"></textarea>
            </div>

            <div class="mb-3">
                <label>Foto</label>
                <input
                    type="file"
                    name="foto"
                    class="form-control">
            </div>

            <div class="mb-3">
                <label>Username</label>
                <input
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Masukkan username"
                    required>
            </div>

            <div class="mb-3">

                <label>Password</label>

                <div class="input-group">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required>

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        id="btnPassword"
                        onclick="lihatPassword()">

                        Lihat

                    </button>

                </div>

            </div>

            <button
                type="submit"
                class="btn btn-success">

                Daftar

            </button>

            <div class="text-center mt-3">

                Sudah punya akun?

                <a href="login.php">
                    Login
                </a>

            </div>         </form>

    </div>

</div>

<script>

function lihatPassword(){

    let password = document.getElementById("password");
    let tombol = document.getElementById("btnPassword");

    if(password.type === "password"){

        password.type = "text";
        tombol.innerHTML = "Sembunyikan";

    }else{

        password.type = "password";
        tombol.innerHTML = "Lihat";

    }

}

</script>

</body>
</html>