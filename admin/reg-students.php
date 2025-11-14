<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])==0){   
    header('location:adminlogin.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Registered Users</title>
<link href="assets/css/bootstrap.css" rel="stylesheet" />
</head>
<body>
<?php include('includes/header.php'); ?>

<div class="content-wrapper">
    <div class="container">
        <h3>Registered Users</h3>

        <div class="panel panel-default">
            <div class="panel-heading">
                Users List
            </div>

            <div class="panel-body">
                <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

<?php
$sql = "SELECT * FROM tblstudents";
$query = $dbh->prepare($sql);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$cnt = 1;

if($query->rowCount() > 0){
foreach($results as $row){
?>
<tr>
<td><?php echo htmlentities($cnt);?></td>
<td><?php echo htmlentities($row->StudentId);?></td>
<td><?php echo htmlentities($row->FullName);?></td>
<td><?php echo htmlentities($row->EmailId);?></td>
<td><?php echo htmlentities($row->Status);?></td>
</tr>
<?php $cnt++; }} ?>

                </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
</body>
</html>
