<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <center>
  <h1>FORM LOGIN</h1>
  <form method="post">
  <input type="text" name="user" placeholder="username"> <br> <br>
   <input type="password" name="pass" placeholder="password"> <br> <br>
   role:
   <select name="role">
    <option value="admin">admin</option>
    <option value="siswa">siswa</option>
   </select> <br> <br>
     <button name="login">masuk</button>
  </form>  
</center>
  <?php
  if(isset($_POST['login'])){
    $u = $_POST['user'];
    $p = $_POST['pass'];
    $r = $_POST['role'];
    if($u=="admin" && $p=="123" && $r=="admin"){
      header("Location: admin.php");
      exit;
    }
    elseif($u=="siswa" && $p=="123" && $r=="siswa"){
      header("Location: formulir.php");
      exit;
    }else{
      echo "LOGIN GAGAL";
    }
  }
  ?>
</body>
</html>