<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['login'])==0){   
    header('location:index.php');
    exit();
}
$sid = $_SESSION['stdid'];
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>Reserved Books</title>
<link href="assets/css/bootstrap.css" rel="stylesheet" />
<link href="assets/css/font-awesome.css" rel="stylesheet" />
<link href="assets/css/style.css" rel="stylesheet" />
</head>
<body>
<?php include('includes/header.php');?>

<div class="content-wrapper">
    <div class="container">
        <div class="row pad-botm">
            <div class="col-md-12">
                <h4 class="header-line">My Reserved Books</h4>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">Reservation Details</div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Book ID</th>
                                <th>Status</th>
                                <th>Reserved On</th>
                            </tr>
                        </thead>
                        <tbody>
<?php 
$sql = "SELECT * FROM reservations WHERE StudentId=:sid ORDER BY id DESC";
$query = $dbh->prepare($sql);
$query->bindParam(':sid',$sid,PDO::PARAM_STR);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount()>0){
foreach($results as $result){ ?>
<tr>
    <td><?php echo htmlentities($cnt);?></td>
    <td><?php echo htmlentities($result->BookId);?></td>
    <td><?php echo htmlentities($result->status);?></td>
    <td><?php echo htmlentities($result->ReserveDate);?></td>
</tr>
<?php $cnt++; } } else { ?>
<tr><td colspan="4" class="text-center">No reservations found</td></tr>
<?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include('includes/footer.php');?>
</body>
</html>
