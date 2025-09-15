<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>R2G File Sharing</title>
    <meta name="viewport" content="width=device-width, user-scalable=no" />
    <link rel="shortcut icon" href="assets/img/favicon.ico">
    <link rel="stylesheet" href="assets/css/ffs.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <script src="assets/js/jquery-2.1.4.min.js" type="text/javascript"></script>
    <script src="assets/js/bootstrap.min.js" type="text/javascript"></script>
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
          <li class="dropdown">
            <a class="dropdown-toggle" data-toggle="dropdown" href="#"><span class="glyphicon glyphicon-book"></span> IPCam Tools <span class="caret"></span></a>
            <ul class="dropdown-menu">
              <li><a href="index.php?pages=input"><span class="glyphicon glyphicon-plus-sign"></span> Add</a></li>
              <li><a href="index.php?pages=home#edit"><span class="glyphicon glyphicon-edit"></span> Edit</a></li>
              <li><a href="index.php?pages=home#remove"><span class="glyphicon glyphicon-remove-sign"></span> Remove</a></li>
            </ul>
          </li>
          <li class="active"><a href="index.php?pages=about"><span class="glyphicon glyphicon-info-sign"></span> About</a></li>
        </ul>
        <ul class="nav navbar-nav navbar-right">
          <li><a href=""><span class="glyphicon glyphicon-user"></span>
            <?php
              if (isset($_SESSION['username'])) {
                echo $_SESSION['full_name'];
              } elseif (!isset($_SESSION['username'])) {
                echo "User";
              }
            ?>
          </a></li>
            <?php
            if (isset($_SESSION['username'])) {
            ?>
              <a href="assets/function/proseslogout.php"><button class="btn btn-danger navbar-btn"><span class="glyphicon glyphicon-log-out"></span> Logout</button></a>
            <?php
            } elseif (!isset($_SESSION['username'])) {
            ?>
              <a href="index.php?pages=login"><button class="btn btn-primary navbar-btn"><span class="glyphicon glyphicon-log-in"></span> Login</button></a>
            <?php
            }
            ?>
        </ul>
      </div>
    </nav>
    <div class="container mgtop-5">
      <div class="row">
        <div class="col-md-8">
          <div class="panel panel-default">
            <div class="pd5">
              <center><h3><a name="aplikasi" style="text-decoration:none;color:black">About Developer</a></h3></center>
              <img src="assets/img/001.jpg" width="100%">
              <table class="table table-stripped">
                <tr>
                  <td>Full Name</td>
                  <td>:</td>
                  <td>Rizal Maulana Yusuf</td>
                </tr>
                <tr>
                  <td>Nickname</td>
                  <td>:</td>
                  <td>R2GYusuf007</td>
                </tr>
                <tr>
                  <td>Call Nama</td>
                  <td>:</td>
                  <td>Rizal</td>
                </tr>
                <tr>
                  <td>Birth Date</td>
                  <td>:</td>
                  <td>Tasikmalaya, 01 Juni 2000</td>
                </tr>
                <tr>
                  <td>Riwayat Pendidikan</td>
                  <td>:</td>
                  <td>
                    <table class="table">
                      <tr>
                        <td>SD Negeri Sirnasari</td>
                        <td>Kabupaten Tasikmlaya</td>
                        <td>2006 - 2011</td>
                      </tr>
                      <tr>
                        <td>SD Negeri Ciumbuleuit 3</td>
                        <td>Kota Bandung</td>
                        <td>2011 - 2012</td>
                      </tr>
                      <tr>
                        <td>SMP Negeri 52</td>
                        <td>Kota Bandung</td>
                        <td>2012 - 2015</td>
                      </tr>
                      <tr>
                        <td>SMK Negeri 2</td>
                        <td>Kota Bandung</td>
                        <td>2015 - 2018</td>
                      </tr>
                    </table>
                  </td>
                </tr>
                <tr>
                  <td>Hobi</td>
                  <td>:</td>
                  <td>Programing, Gaming, Coding, Hacking</td>
                </tr>
                <tr>
                  <td>Cita - cita</td>
                  <td>:</td>
                  <td>Programer, Hacker</td>
                </tr>
              </table>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="panel panel-default">
            <div class="pd5">
              <h3>Developers</h3>
              Rizal Maulana Yusuf <br>
              Fajar Yusup Maulana <br>
              Hamdan Mahendara <br>
              Maulana Zakki <br>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="sticky-footer">
      <h4>Copyright &copy; 2017 R2GYusuf007</h4>
    </div>
  </body>
</html>
