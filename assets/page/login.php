<?php
  if(isset($_SESSION['username'])) {
    header("location:assets/page/home.php");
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
    <style>
      body {
        background-color: #b8b8b8;
      }
    </style>
  </head>
  <body>
    <div class="container mgtop-10">
      <div class="row">
        <div class="col-md-4"></div>
        <div class="col-md-4">
          <div class="panel panel-default">
            <div class="pd5">
              <h3>IPCam TCU | Login</h3>
              <?php
              if (isset($_GET['act'])) {
                if($_GET['act'] == 'flbf') {
                  echo '<span class="text-danger">Fill The Blank Field</span>';
                } else if($_GET['act'] == 'ntmt') {
                  echo '<span class="text-danger">Username or Password did not match</span>';
                } else if($_GET['act'] == 'ndlg') {
                  echo '<span class="text-danger">Login before continuing</span>';
                }
              }
              ?>
              <form action="assets/function/proseslogin.php" method="post">
                <div class="form-group">
                  <div class="input-group">
                    <div class="input-group-addon">
                      <span class="glyphicon glyphicon-user"></span>
                    </div>
                    <input class="form-control" type="text" name="username" placeholder="Username">
                  </div>
                </div>
                <div class="form-group">
                  <div class="input-group">
                    <div class="input-group-addon">
                      <span class="glyphicon glyphicon-lock"></span>
                    </div>
                    <input class="form-control" type="password" name="password" placeholder="Password">
                  </div>
                </div>
                <hr>
                <div class="form-group" align="right">
                  <a href="index.php"><button type="button" class="btn btn-sm btn-danger"><span class="glyphicon glyphicon-remove-sign"></span> Cancel</button></a>
                  <button type="submit" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-log-in"></span> Login</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <div class="col-md-4"></div>
      </div>
    </div>
    <div class="fixed-footer">
      <h4>Copyright &copy; 2017 VHS2 Bandung</h4>
    </div>
  </body>
</html>
