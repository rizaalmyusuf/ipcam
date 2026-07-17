<?php
require_once("koneksi.php");
$ip = $_POST['ipaddress'];
$user = $_POST['user'];
$pwd = $_POST['password'];
$typelocation = $_POST['pilihan'];
$location = $_POST['location'];
$merk = $_POST['merk'];
$model = $_POST['model'];
$sn = $_POST['sn'];
$ket = $_POST['ket'];
$stat = $_POST['stat'];
$sql = "SELECT * FROM tipcam WHERE ipaddress = '$ip'";
$result = db_query($konek, $sql);
if ($result) {
  $rowcount = count(db_fetch_all($result, SQLITE3_NUM));
  if($rowcount > 0) {
    header("location:../../index.php?pages=input&act=arrt");
  }
  else if (empty($ip) || empty($user) || empty($pwd) || empty($location) || empty($typelocation)) {
    header("location:../../index.php?pages=input&act=flbf");
  }
  else if(isset($ip) && isset($user) && isset($pwd) && isset($location) && isset($typelocation)) {
    db_exec($konek, "INSERT INTO tipcam(ipaddress, user, password, typelocation, location, merk, model, sn, ket, stat) VALUES('$ip','$user', '$pwd', '$typelocation', '$location','$merk','$model','$sn','$ket','$stat')");
    header("location:../../index.php?pages=input&act=succ");
  }
  else {
    header("location:../../index.php?pages=input&act=fail");
  }
  db_free_result($result);
}
?>
