<?php
  if(!isset($_SESSION['username'])) {
  header('location:index.php?pages=login&act=ndlg'); }
  require_once("assets/function/koneksi.php");
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>IPCam TCU</title>
    <meta name="viewport" content="width=device-width, user-scalable=no" />
    <link rel="shortcut icon" href="assets/img/favicon.ico">
    <link rel="stylesheet" href="assets/css/ffs.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <script src="assets/js/jquery-2.1.4.min.js" type="text/javascript"></script>
    <script src="assets/js/bootstrap.min.js" type="text/javascript"></script>
    <style>
      body {
        background-color: #b8b8b8;
      }
    </style>
  </head>
  <body>
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
      <div class="navbar-header">
        <button type="button" style="border: none" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
          <span class="sr-only">Toggle Navigation</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>
        <a href="index.php" class="navbar-brand">IPCam TCU</a>
      </div>
      <div class="collapse navbar-collapse navbar-ex1-collapse">
        <ul class="nav navbar-nav">
          <li><a href="index.php"><span class="glyphicon glyphicon-home"></span> Home</a></li>
          <li class="dropdown active">
            <a class="dropdown-toggle" data-toggle="dropdown" href="#"><span class="glyphicon glyphicon-book"></span> IPCam Tools <span class="caret"></span></a>
            <ul class="dropdown-menu">
              <li class="active"><a href="index.php?pages=input"><span class="glyphicon glyphicon-plus-sign"></span> Add</a></li>
              <li><a href="index.php#edit"><span class="glyphicon glyphicon-edit"></span> Edit</a></li>
              <li><a href="index.php#remove"><span class="glyphicon glyphicon-remove-sign"></span> Remove</a></li>
            </ul>
          </li>
          <li><a href="index.php?pages=about"><span class="glyphicon glyphicon-info-sign"></span> About</a></li>
        </ul>
        <ul class="nav navbar-nav navbar-right">
          <li><a href=""><span class="glyphicon glyphicon-user"></span> <?php echo $_SESSION['full_name']; ?></a></li>
	        <a href="assets/function/proseslogout.php"><button class="btn btn-danger navbar-btn"><span class="glyphicon glyphicon-log-out"></span> Logout</button></a>
        </ul>
      </div>
    </nav>
    <div class="container mgtop-5">
      <div class="row">
        <div class="col-md-8">
          <div class="panel panel-default">
            <div class="pd5">
              <center><h3><a name="aplikasi" style="text-decoration:none;color:black">IPCam TCU - Input</a></h3></center>
              <form action="assets/function/aksi_input.php" method="post">
                <div class="form-group">
                <table class="table table-stripped">
                  <tr>
                    <td>Type Location *</td>
                    <td>
                      <select name="pilihan" class="form-control">
                        <option value=""></option>
                        <option value="1">Office</option>
                        <option value="2">Outdoor</option>
                        <option value="3">Kelas</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td>IP Address *</td>
                    <td><input class="form-control" type="text" name="ipaddress" maxlength="15"></td>
                  </tr>
                  <tr>
                    <td>User *</td>
                    <td><input class="form-control" type="text" name="user" maxlength="15"></td>
                  </tr>
                  <tr>
                    <td>Password *</td>
                    <td><input class="form-control" type="text" name="password" maxlength="15"></td>
                  </tr>
                  <tr>
                    <td>Location (Gedung - Ruang)*</td>
                    <td><input class="form-control" type="text" name="location" placeholder="Example : Gedung A - Ruang Utama / Gd. A - R. Utama"></td>
                  </tr>
                  <tr>
                    <td>Merk</td>
                    <td><input class="form-control" type="text" name="merk"></td>
                  </tr>
                  <tr>
                    <td>Type / Model</td>
                    <td><input class="form-control" type="text" name="model"></td>
                  </tr>
                  <tr>
                    <td>Serial Number</td>
                    <td><input class="form-control" type="text" name="sn" value="SN/"></td>
                  </tr>
                  <tr>
                    <td>Keterangan</td>
                    <td><input class="form-control" type="text" name="ket"></td>
                  </tr>
                  <tr>
                    <td>Status</td>
                    <td><input class="form-control" type="text" name="stat"></td>
                  </tr>
                </table>
                <?php
                  if(isset($_GET['act'])) {
                    if($_GET['act'] == 'flbf') {
                      echo '<span class="text-danger">Fill The Blank Field</span>';
                    } else if($_GET['act'] == 'arrt') {
                      echo '<span class="text-danger">IPCam already registered</span>';
                    } else if($_GET['act'] == 'ndlg') {
                      echo '<span class="text-danger">Login before continuing</span>';
                    } else if($_GET['act'] == 'fail') {
                      echo '<span class="text-danger">Process failed</span>';
                    } else if($_GET['act'] == 'succ') {
                      echo '<span class="text-success">Process success</span>';
                    }
                  }
                ?>
                <button type="submit" name="input" class="btn btn-sm btn-success form-control"><span class="glyphicon glyphicon-plus-sign"></span> Input</button>
              </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="sticky-footer">
      <h4>Copyright &copy; 2017 VHS2 Bandung</h4>
    </div>
  </body>
</html>
