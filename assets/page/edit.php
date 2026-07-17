<?php
  if(!isset($_SESSION['username'])) {
  header('location:index.php?pages=login&act=ndlg'); }
  require_once("assets/function/koneksi.php");
  $data = array();

  if(isset($_GET['id'])){
		$id		= $_GET['id'];
    $query	= $konek->query('SELECT * FROM tipcam WHERE ip_id = "'.$id.'"');
    $data  	= $query ? $query->fetchArray(SQLITE3_ASSOC) : false;
	}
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
              <li><a href="index.php?pages=input"><span class="glyphicon glyphicon-plus-sign"></span> Add</a></li>
              <li class="active"><a href="index.php#edit"><span class="glyphicon glyphicon-edit"></span> Edit</a></li>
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
        <div class="col-md-8"></div>
        <div class="col-md-8">
          <div class="panel panel-default">
            <div class="pd5">
              <center><h3><a name="aplikasi" style="text-decoration:none;color:black">IPCam TCU - Edit</a></h3></center>
              <form action="assets/function/aksi_edit.php" method="post">
                <div class="form-group">
                <table class="table table-stripped">
                  <tr hidden="hidden">
                    <td>IP ID</td>
                    <td>
                      <input class="form-control" type="text" name="ip_id" maxlength="15" value="<?php echo $data['ip_id']; ?>">
                    </td>
                  </tr>
                  <tr>
                  <tr>
                    <td>IP Address *</td>
                    <td>
                      <input class="form-control" type="text" name="ipaddress" maxlength="15" value="<?php echo $data['ipaddress']; ?>">
                    </td>
                  </tr>
                  <tr>
                    <td>User *</td>
                    <td>
                      <input class="form-control" type="text" name="user" maxlength="15" value="<?php echo $data['user']; ?>">
                    </td>
                  </tr>
                  <tr>
                    <td>Password *</td>
                    <td>
                      <input class="form-control" type="text" name="password" maxlength="15" value="<?php echo $data['password']; ?>">
                    </td>
                  </tr>
                  <tr>
                    <td>Type Location *</td>
                    <td>
                      <?php
                      if (isset($data['typelocation'])) {
                        if ($data['typelocation'] == '1') {
                            echo "<select name='pilihan' class='form-control'>";
                            echo "<option value=''></option>";
                            echo "<option value='1' selected>Office</option>";
                            echo "<option value='2'>Outdoor</option>";
                            echo "<option value='3'>Kelas</option>";
                            echo "</select>";
                        } elseif ($data['typelocation'] == '2') {
                          echo "<select name='pilihan' class='form-control'>";
                          echo "<option value=''></option>";
                          echo "<option value='1'>Office</option>";
                          echo "<option value='2' selected>Outdoor</option>";
                          echo "<option value='3'>Kelas</option>";
                          echo "</select>";
                        } elseif ($data['typelocation'] == '3') {
                          echo "<select name='pilihan' class='form-control'>";
                          echo "<option value=''></option>";
                          echo "<option value='1'>Office</option>";
                          echo "<option value='2'>Outdoor</option>";
                          echo "<option value='3' selected>Kelas</option>";
                          echo "</select>";
                        }
                      }
                      ?>
                    </td>
                  </tr>
                  <tr>
                    <td>Location (Gedung - Ruang)*</td>
                    <td>
                      <input class="form-control" type="text" name="location" value="<?php echo $data['location']; ?>">
                    </td>
                  </tr>
                  <tr>
                    <td>Merk</td>
                    <td>
                      <input class="form-control" type="text" name="merk" value="<?php echo $data['merk']; ?>">
                    </td>
                  </tr>
                  <tr>
                    <td>Type / Model</td>
                    <td>
                      <input class="form-control" type="text" name="model" value="<?php echo $data['model']; ?>">
                    </td>
                  </tr>
                  <tr>
                    <td>Serial Number</td>
                    <td>
                      <input class="form-control" type="text" name="sn" value="<?php echo $data['sn']; ?>">
                    </td>
                  </tr>
                  <tr>
                    <td>Keterangan</td>
                    <td>
                      <input class="form-control" type="text" name="ket" value="<?php echo $data['ket']; ?>">
                    </td>
                  </tr>
                  <tr>
                    <td>Status</td>
                    <td>
                      <input class="form-control" type="text" name="stat" value="<?php echo $data['stat']; ?>">
                    </td>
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
                      echo '<span class="text-danger">Process success</span>';
                    }
                  }
                ?>
                <button type="submit" name="edit" class="btn btn-sm btn-warning form-control"><span class="glyphicon glyphicon-edit"></span> Edit</button>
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
