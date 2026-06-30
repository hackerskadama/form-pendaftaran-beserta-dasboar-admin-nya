<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Karang Taruna</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
            font-family:Arial, Helvetica, sans-serif;

            background-image:url('karangTARUAN.jpg');
            background-size:cover;
            background-position:center;
            background-repeat:no-repeat;
            background-attachment:fixed;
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

        .card{

            width:100%;
            max-width:430px;

            border:none;
            border-radius:18px;

            background:rgba(255,255,255,.90);

            backdrop-filter:blur(8px);

            box-shadow:0 5px 25px rgba(0,0,0,.30);

            overflow:hidden;

        }

        .logo{

            width:120px;
            margin:20px auto 10px;
            display:block;

        }

        .card-header{

            background:#0d6efd;
            color:white;
            text-align:center;
            padding:18px;

        }

        .card-header h3{

            margin:0;
            font-weight:bold;

        }

        .card-body{

            padding:25px;

        }

        label{

            font-weight:bold;
            margin-bottom:5px;

        }

        .btn-login{

            width:100%;
            font-weight:bold;

        }

        .input-group button{

            min-width:100px;

        }

        @media(max-width:768px){

            body{

                padding:15px;

            }

            .card{

                max-width:100%;

            }

            .logo{

                width:90px;

            }

            .card-body{

                padding:18px;

            }

            h3{

                font-size:22px;

            }

            .form-control{

                font-size:15px;

            }

            .btn{

                width:100%;

            }

            .input-group button{

                width:auto;

            }

        }

    </style>

</head>

<body>

<div class="card">

    <img src="karangTARUAN.jpg" class="logo">

    <div class="card-header">

        <h3>LOGIN KARANG TARUNA</h3>

    </div>

    <div class="card-body">

        <form action="proses_login.php" method="POST">

            <div class="mb-3">

                <label>Username</label>

                <input
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Masukkan Username"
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
                        placeholder="Masukkan Password"
                        required>

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        onclick="lihatPassword()"
                        id="btnPassword">

                        Lihat

                    </button>

                </div>

            </div>

            <button
                type="submit"
                class="btn btn-primary btn-login">

                Login

            </button>

            <div class="text-center mt-4">

                Belum punya akun?

                <a href="index.php">

                    Daftar Sekarang

                </a>

            </div>

        </form>

    </div>

</div>

<script>

function lihatPassword(){

    let password=document.getElementById("password");
    let tombol=document.getElementById("btnPassword");

    if(password.type=="password"){

        password.type="text";
        tombol.innerHTML="Sembunyikan";

    }else{

        password.type="password";
        tombol.innerHTML="Lihat";

    }

}

</script>

</body>
</html>