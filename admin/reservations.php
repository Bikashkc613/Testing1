<?php
session_start();
error_reporting(0);
include('../includes/config.php');

if(strlen($_SESSION['alogin'])==0){
    header('location:adminlogin.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Reservations</title>
<link href="assets/css/bootstrap.css" rel="stylesheet" />
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="content-wrapper">
    <div class="container">

        <h3>Book Reservations</h3>

        <div class="panel panel-default">
            <div class="panel-heading">
                Reservation Requests
            </div>

            <div class="panel-body">
                <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Book</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

<?php
$sql = "SELECT tblreservation.*, tblstudents.FullName, tblbooks.BookName 
        FROM tblreservation
        JOIN tblstudents ON tblstudents.StudentId = tblreservation.StudentID
        JOIN tblbooks ON tblbooks.id = tblreservation.BookID";

$query = $dbh->prepare($sql);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$cnt = 1;

foreach($results as $row){
?>

<tr>
<td><?php echo htmlentities($cnt); ?></td>
<td><?php echo htmlentities($row->FullName); ?></td>
<td><?php echo htmlentities($row->BookName); ?></td>
<td><?php echo htmlentities($row->status); ?></td>
<td>
<a href="reservation-action.php?id=<?php echo $row->id;?>&action=accept" class="btn btn-success btn-sm">Accept</a>
<a href="reservation-action.php?id=<?php echo $row->id;?>&action=deny" class="btn btn-danger btn-sm">Deny</a>
</td>
</tr>

<?php $cnt++; } ?>

                </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

</body>
</html>
