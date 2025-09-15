<?php
require_once("koneksi.php");
$id = $_POST['ip_id'];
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
if ($result=mysqli_query($konek,$sql)) {
  $rowcount=mysqli_num_rows($result);
  if (empty($ip) || empty($user) || empty($pwd) || empty($location) || empty($typelocation)) {
    header("location:../../index.php?pages=edit&id=$id&act=flbf");
  }
  else if(isset($ip) && isset($user) && isset($pwd) && isset($location) && isset($typelocation)) {
    mysqli_query($konek, "UPDATE tipcam SET ipaddress='$ip', user='$user', password='$pwd', typelocation='$typelocation', location='$location', merk='$merk', model='$model', sn='$sn', ket='$ket', stat='$stat' WHERE ip_id='$id'");
    header("location:../../index.php?pages=home");
  }
  else {
    header("location:../../index.php?pages=edit&id=$id&act=fail");
  }
  mysqli_free_result($result);
}
?>
