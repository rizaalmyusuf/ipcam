<?php
require_once('koneksi.php');
$ip	= $_GET['ip'];

$sql 	= "DELETE FROM tipcam WHERE ipaddress='$ip'";
$query	= mysqli_query($konek,$sql);
header('location:../../index.php?pages=home');
?>
