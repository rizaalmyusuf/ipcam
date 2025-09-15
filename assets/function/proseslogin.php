<?php
  session_start();
  require_once("koneksi.php");

  $username = $_POST['username'];
  $pass = md5($_POST['password']);
  $sql="SELECT * FROM akun WHERE username = '$username'";
  $result=mysqli_query($konek,$sql);
  $rowcount=mysqli_num_rows($result);
  $row=mysqli_fetch_array($result,MYSQLI_NUM);

  if (empty($username) || empty($_POST['password'])) {
    header('location:../../index.php?pages=login&act=flbf');
  }
  else if($rowcount == 0 || $row[2] != $pass) {
    header('location:../../index.php?pages=login&act=ntmt');
  }
  else {
    $_SESSION['username'] = $row[1];
    $_SESSION['password'] = $row[2];
    $_SESSION['full_name'] = $row[3];
    header("location:../../index.php?pages=home");
  }
?>
