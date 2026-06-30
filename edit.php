<?php
include 'koneksi.php';
$id = $_GET['id'];

// ambil data peserta berdasarkan id
$data = mysqli_query($koneksi, "SELECT * FROM pendaftaran WHERE id='$id'");
$d = mysqli_fetch_array($data);

// cek apakah data ditemukan
if (!$d) {
  echo "<div class='text-center text-danger mt-5'><h4>Data dengan ID $id tidak ditemukan!</h4></div>";
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Peserta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-image: url('karangTARUAN.jpg'); /* pastikan nama file benar */
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;
      margin: 0;
      padding: 40px 0;
      min-height: 100vh;
    }
    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background-color: rgba(255, 255, 255, 0.6);
      z-index: -1;
    }
    .card {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
      width: 100%;
      max-width: 600px;
      margin: auto;
    }
    .card-header {
      font-weight: bold;
      font-size: 1.3rem;
    }
  </style>
</head>
<body>

  <div class="card shadow-lg border-0">
    <div class="card-header bg-primary text-white text-center">
      <h3 class="mb-0">Edit Peserta</h3>
    </div>
    <div class="card-body">
      <form action="update.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $d['id']; ?>">

        <div class="mb-3">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" name="nama" value="<?php echo $d['nama']; ?>" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Tanggal Lahir</label>
          <input type="date" name="ttl" value="<?php echo $d['ttl']; ?>" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Agama</label>
          <select name="agama" class="form-select">
            <option <?php if($d['agama']=='Islam') echo 'selected'; ?>>Islam</option>
            <option <?php if($d['agama']=='Kristen') echo 'selected'; ?>>Kristen</option>
            <option <?php if($d['agama']=='Katolik') echo 'selected'; ?>>Katolik</option>
            <option <?php if($d['agama']=='Hindu') echo 'selected'; ?>>Hindu</option>
            <option <?php if($d['agama']=='Budha') echo 'selected'; ?>>Budha</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Gender</label><br>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="gender" value="Laki-laki" <?php if($d['gender']=='Laki-laki') echo 'checked'; ?>>
            <label class="form-check-label">Laki-laki</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="gender" value="Perempuan" <?php if($d['gender']=='Perempuan') echo 'checked'; ?>>
            <label class="form-check-label">Perempuan</label>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Alamat</label>
          <textarea name="alamat" class="form-control" rows="3"><?php echo $d['alamat']; ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Foto</label>
          <input type="file" name="foto" class="form-control">
          <?php if($d['foto'] != "") { ?>
            <img src="upload/<?php echo $d['foto']; ?>" width="80" class="mt-2 rounded">
          <?php } else { echo "<p class='text-muted mt-2'>Tidak ada foto</p>"; } ?>
        </div>

        <div class="text-center mt-3">
          <button type="submit" class="btn btn-success btn-sm">Update</button>
          <a href="data.php" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
      </form>
    </div>
  </div>

</body>
</html>
