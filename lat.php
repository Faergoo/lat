<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <form method="POST">
    <input type="text" name="username" placeholder="masukkan nama"> <br> <br>
        <input type="text" name="gmail" placeholder="masukkan gmail"> <br><br>
            <input type="password" name="password" placeholder="masukkan password"> <br><br>
            <button type="submit" name="submit">kririm</button>
  </form>
  <?php
    include 'koneksi.php';
    if(isset($_POST['submit'])) {
      $username = $_POST['username'];
      $gmail = $_POST['gmail'];
      $password = $_POST['password'];

      mysqli_query ($conn, "INSERT INTO users (username, gmail, password)
      VALUES ('$username', '$gmail', '$password')");
      echo "data berhasil disimpan";
    }
  ?>
</body>
</html>