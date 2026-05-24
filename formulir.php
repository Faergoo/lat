<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulir</title>
</head>
<body>
  <form method="POST">
    <input type="text" name="nis" placeholder="Masukkan nis">
    <input type="text" name="lokasi" placeholder="Masukkan alamat">
    <input type="text" name="keterangan" placeholder="Masukkan Keterangan">
    <button type="submit" name="submit">kirim</button>
  </form>

  <?php
    include 'koneksi.php';
    if (isset($_POST ['submit'])) {
     $nis =  $_POST ['nis'];
     $lokasi = $_POST ['lokasi'];
     $keterangan = $_POST ['keterangan'];

       mysqli_query($conn, "INSERT INTO pengaduan2 (nis, lokasi, keterangan) 
       VALUES ('$nis', '$lokasi', '$keterangan')");
       echo 'pengaduan berhasil dikirim';
    }
  ?>
</body>
</html>