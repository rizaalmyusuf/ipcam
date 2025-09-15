<?php
  if(!isset($_SESSION['username'])) {
    header('location:index.php?pages=login&act=ndlg');
  }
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
      body {background-color: #b8b8b8;}
      tr {text-align: center;}
      th {text-align: center;}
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
          <li class="active"><a href="index.php"><span class="glyphicon glyphicon-home"></span> Home</a></li>
          <li class="dropdown">
            <a class="dropdown-toggle" data-toggle="dropdown" href="#"><span class="glyphicon glyphicon-book"></span> IPCam Tools <span class="caret"></span></a>
            <ul class="dropdown-menu">
              <li><a href="index.php?pages=input"><span class="glyphicon glyphicon-plus-sign"></span> Add</a></li>
              <li><a href="#edit"><span class="glyphicon glyphicon-edit"></span> Edit</a></li>
              <li><a href="#remove"><span class="glyphicon glyphicon-remove-sign"></span> Remove</a></li>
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
        <div class="col-md-12">
          <div class="panel panel-default table-responsive">
            <div class="pd5">
              <center><h3><a name="list" style="text-decoration:none;color:black">IPCam TCU - List
                <?php
                  if (isset($_GET['f'])) {
                    if ($_GET['f'] == 'office') {
                      echo " - Office";
                    } elseif ($_GET['f'] == 'outdoor') {
                      echo " - Outdoor";
                    } elseif ($_GET['f'] == 'kelas') {
                      echo " - Kelas";
                    } elseif ($_GET['f'] == 'all') {
                      echo " - All";
                    }
                  } else {
                    echo " - All";
                  }
                ?>
              </a></h3></center>
              <form method="post" action="assets/function/filter.php">
                <div class="form-group">
                  <div class="input-group">
                    <div class="input-group-addon">
                      <span class="glyphicon glyphicon-facetime-video"></span>
                    </div>
                    <div class="dropdown">
                      <button class="btn btn-sm btn-primary" type="button" data-toggle="dropdown">~~ FILTER ~~</button>
                          <ul class="dropdown-menu">
                            <li><a href="index.php?pages=home&f=all">ALL</a></li>
                            <li><a href="index.php?pages=home&f=office">OFFICE</a></li>
                            <li><a href="index.php?pages=home&f=outdoor">OUTDOOR</a></li>
                            <li><a href="index.php?pages=home&f=kelas">KELAS</a></li>
                          </ul>
                    </div>
                  </div>
                </div>
              </form>
               <table class="table table-stripped">
                <tr>
                  <th rowspan="2"><b><br>No</b></th>
		              <th colspan="2"><b>IP Info</b></th>
                  <th rowspan="2"><b><br>Type Location</b></th>
                  <th rowspan="2"><b><br>Location</b></th>
                  <th colspan="3"><b>Hardware Info</b></th>
                  <th rowspan="2"><b><br>Ket</b></th>
                  <th rowspan="2"><b><br>Status</b></th>
                  <th colspan="2" rowspan="2"><br>
                    <a href="index.php?pages=input">
                      <button type="button" name="input" class="btn btn-lg btn-success" title="Add"><span class="glyphicon glyphicon-plus-sign"></span></button>
                    </a>
                  </th>
                </tr>
                <tr>
                  <th><b>Address</b></th>
                  <th><b>User / Password</b></th>
                  <th><b>Merk</b></th>
                  <th><b>Type / Model</b></th>
                  <th><b>Serial Number</b></th>
                </tr>
                <?php
                  include 'assets/function/koneksi.php';
                  if (!isset($_GET['f'])) {
                    $sql = mysqli_query($konek,"SELECT * FROM tipcam ORDER BY ip_id DESC");
                  }
                  else if (isset($_GET['f'])) {
                    if($_GET['f'] == 'office') {
                      $sql = mysqli_query($konek,"SELECT * FROM tipcam WHERE typelocation = 1");
                    } elseif ($_GET['f'] == 'outdoor') {
                      $sql = mysqli_query($konek,"SELECT * FROM tipcam WHERE typelocation = 2");
                    } elseif ($_GET['f'] == 'kelas') {
                      $sql = mysqli_query($konek,"SELECT * FROM tipcam WHERE typelocation = 3");
                    } elseif ($_GET['f'] == 'all') {
                      $sql = mysqli_query($konek,"SELECT * FROM tipcam ORDER BY ip_id DESC");
                    }
                  }
                  $no =1;
                  while($data = mysqli_fetch_array($sql)) {
                  ?>
                  <tr>
                    <td><?php echo $no;?></td>
                    <td><a href="http://<?php echo $data['ipaddress']; ?>" target="_blank"><?php echo $data['ipaddress']; ?></a></td>
                    <td><?php echo $data['user']; ?> / <?php echo $data['password']; ?></td>
                    <td>
                      <?php
                        if ($data['typelocation'] == '1') {
                          echo "Office";
                        } elseif ($data['typelocation'] == '2') {
                          echo "Outdoor";
                        } elseif ($data['typelocation'] == '3') {
                          echo "Kelas";
                        }
                      ?>
                    </td>
                    <td><?php echo $data['location']; ?></td>
                    <td><?php echo $data['merk']; ?></td>
                    <td><?php echo $data['model']; ?></td>
                    <td><?php echo $data['sn']; ?></td>
                    <td><?php echo $data['ket']; ?></td>
                    <td><?php echo $data['stat']; ?></td>
                    <td>
                      <a href="index.php?pages=edit&id=<?php echo $data['ip_id']; ?>" id="edit">
                        <button type="button" name="edit" class="btn btn-warning btn-xs" title="Edit"><span class="glyphicon glyphicon-edit"></span></button>
                      </a>
                      <a href="assets/function/aksi_delete.php?ip=<?php echo $data['ipaddress']; ?>" id="remove">
                        <button type="button" name="delete" class="btn btn-danger btn-xs" title="Remove" onclick="return confirm('Are you sure ?');"><span class="glyphicon glyphicon-remove-sign"></span></button>
                      </a>
                    </td>
                  </tr>
                  <?php
                    $no++;
                  }
                ?>
              </table>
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
