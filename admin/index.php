<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(isset($_POST['login']))
{
  $uname=$_POST['username'];
  $password=md5($_POST['password']);
  $sql ="SELECT UserName,Password FROM admin WHERE UserName=:uname and Password=:password";
  $query= $dbh -> prepare($sql);
  $query-> bindParam(':uname', $uname, PDO::PARAM_STR);
  $query-> bindParam(':password', $password, PDO::PARAM_STR);
  $query-> execute();
  $results=$query->fetchAll(PDO::FETCH_OBJ);
  if($query->rowCount() > 0)
  {
    $_SESSION['alogin']=$_POST['username'];
    echo "<script type='text/javascript'> document.location = 'dashboard.php'; </script>";
  } 
  else{
    echo "<script>alert('Invalid Details');</script>";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Admin Login</title>
<link href="assets/css/bootstrap.css" rel="stylesheet" />
<link href="assets/css/style.css" rel="stylesheet" />
</head>
<body>
<div class="container">
  <div class="row text-center " style="margin-top:100px;">
    <div class="col-md-12">
      <h2> Library Management System | Admin Login </h2>
    </div>
  </div>
  <div class="row ">
    <div class="col-md-4 col-md-offset-4 col-sm-6 col-sm-offset-3">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>Login to your account</strong>
        </div>
        <div class="panel-body">
          <form role="form" method="post">
            <div class="form-group">
              <label>Enter Username</label>
              <input class="form-control" type="text" name="username" required />
            </div>
            <div class="form-group">
              <label>Password</label>
              <input class="form-control" type="password" name="password" required />
            </div>
            <button type="submit" name="login" class="btn btn-primary">Login</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
