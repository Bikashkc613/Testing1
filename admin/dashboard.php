dashboard.php

<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
  { 
header('location:index.php');
}
else{?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Admin Dashboard</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <style>
        /* make the whole card clickable */
        .dashboard-card { text-decoration: none; color: inherit; display:block; }
        .dashboard-card .back-widget-set { transition: transform .08s ease; }
        .dashboard-card:hover .back-widget-set { transform: translateY(-4px); }
    </style>
</head>
<body>
<?php include('includes/header.php');?>
<?php include('includes/menubar.php');?>
<div class="content-wrapper">
     <div class="container">
        <div class="row">
 <?php 
// Total Listed Books
$sql = "SELECT id from tblbooks";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$listdbooks=$query->rowCount();

// Total Issued Books
$sql1 = "SELECT id from tblissuedbookdetails";
$query1 = $dbh -> prepare($sql1);
$query1->execute();
$results1=$query1->fetchAll(PDO::FETCH_OBJ);
$issuedbooks=$query1->rowCount();

// Registered Users
$sql2 = "SELECT StudentId from tblstudents";
$query2 = $dbh -> prepare($sql2);
$query2->execute();
$results2=$query2->fetchAll(PDO::FETCH_OBJ);
$regstds=$query2->rowCount();

// Authors Listed
$sql3 = "SELECT id from tblauthors";
$query3 = $dbh -> prepare($sql3);
$query3->execute();
$results3=$query3->fetchAll(PDO::FETCH_OBJ);
$authors=$query3->rowCount();

// Categories Listed
$sql4 = "SELECT id from tblcategory";
$query4 = $dbh -> prepare($sql4);
$query4->execute();
$results4=$query4->fetchAll(PDO::FETCH_OBJ);
$categories=$query4->rowCount();
?>
                    <div class="col-md-3 col-sm-3 col-xs-6">
                      <a class="dashboard-card" href="manage-books.php">
                      <div class="alert alert-info back-widget-set text-center">
                        <i class="fa fa-book fa-4x"></i>
                        <h3><?php echo htmlentities($listdbooks);?> </h3>
                        Books Listed
                      </div>
                      </a>
                    </div>
             
                    <div class="col-md-3 col-sm-3 col-xs-6">
                      <a class="dashboard-card" href="manage-issued-books.php">
                      <div class="alert alert-success back-widget-set text-center">
                        <i class="fa fa-bars fa-4x"></i>
                        <h3><?php echo htmlentities($issuedbooks);?> </h3>
                        Times Book Issued
                      </div>
                      </a>
                    </div>

                    <div class="col-md-3 col-sm-3 col-xs-6">
                      <a class="dashboard-card" href="reg-students.php">
                      <div class="alert alert-warning back-widget-set text-center">
                        <i class="fa fa-users fa-4x"></i>
                        <h3><?php echo htmlentities($regstds);?></h3>
                       Registered Users
                      </div>
                      </a>
                    </div>

                    <div class="col-md-3 col-sm-3 col-xs-6">
                      <a class="dashboard-card" href="manage-authors.php">
                      <div class="alert alert-danger back-widget-set text-center">
                        <i class="fa fa-user fa-4x"></i>
                        <h3><?php echo htmlentities($authors);?></h3>
                       Authors Listed
                      </div>
                      </a>
                    </div>

                    <div class="col-md-3 col-sm-3 col-xs-6" style="margin-top:15px;">
                      <a class="dashboard-card" href="manage-categories.php">
                      <div class="alert alert-primary back-widget-set text-center">
                        <i class="fa fa-list fa-4x"></i>
                        <h3><?php echo htmlentities($categories);?></h3>
                       Listed Categories
                      </div>
                      </a>
                    </div>

        </div>
    </div>
</div>

<?php include('includes/footer.php');?>
<script src="assets/js/jquery-1.10.2.js"></script>
<script src="assets/js/bootstrap.js"></script>
<script src="assets/js/custom.js"></script>
</body>
</html>
<?php } ?>