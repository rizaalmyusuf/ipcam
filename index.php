<?php
  if (php_sapi_name() === 'cli-server') {
    $requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $filePath = __DIR__ . $requestPath;

    if ($requestPath !== '/index.php' && is_file($filePath)) {
      return false;
    }
  }

  session_start();
  if(!isset($_GET['pages'])) {
    if(isset($_SESSION['username']) && isset($_SESSION['password'])) {
      $_GET['pages'] = 'home';
    } else if (isset($_POST['input'])) {
      $_GET['pages'] = 'input';
    } else if (isset($_POST['edit'])) {
      $_GET['pages'] = 'edit';
    } elseif (isset($_POST['login'])) {
      $_GET['pages'] = 'login';
    } elseif (isset($_POST['about'])) {
      $_GET['pages'] = 'about';
    } else {
      $_GET['pages'] = 'welcome';
    }
  }

  switch ($_GET['pages']) {
    case 'home':
        include('assets/page/home.php');
    break;

    case 'login':
        include('assets/page/login.php');
    break;

    case 'welcome':
        include('assets/page/welcome.php');
    break;

    case 'input':
        include('assets/page/input.php');
    break;

    case 'edit':
        include('assets/page/edit.php');
    break;

    case 'about':
        include('assets/page/about.php');
    break;

    default:
        header('location:404.php');
    break;
  }
?>
