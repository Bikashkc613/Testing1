<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0){
    header('location:adminlogin.php');
    exit();
}

// Handle accept/deny actions
if(isset($_GET['action']) && isset($_GET['id'])){
    $action = $_GET['action'];
    $id = intval($_GET['id']);
    if($action === 'accept'){
        $stmt = $dbh->prepare("UPDATE tblreservation SET Status='Accepted' WHERE ReservationID=:id");
    } elseif($action === 'deny'){
        $stmt = $dbh->prepare("UPDATE tblreservation SET Status='Denied' WHERE ReservationID=:id");
    } else {
        $stmt = null;
    }
    if($stmt){
        $stmt->bindParam(':id',$id,PDO::PARAM_INT);
        $stmt->execute();
        $_SESSION['resmsg'] = "Reservation updated.";
        header("Location: pending-reservations.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Pending Reservations</title>
<link href="assets/css/bootstrap.css" rel="stylesheet" /></head>
<body>
<?php include('includes/header.php'); ?>
<div class="container content-wrapper">
    <h3>Pending Reservations</h3>
    <?php if(!empty($_SESSION['resmsg'])){ echo "<div class='alert alert-info'>".$_SESSION['resmsg']."</div>"; unset($_SESSION['resmsg']); } ?>
    <table class="table table-bordered">
        <thead><tr><th>#</th><th>ReservationID</th><th>Book</th><th>Student</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
<?php
$sql = "SELECT r.ReservationID, r.BookID, r.StudentID, r.Status, b.BookName, s.FullName
        FROM tblreservation r
        LEFT JOIN tblbooks b ON b.id = r.BookID
        LEFT JOIN tblstudents s ON s.StudentId = r.StudentID
        ORDER BY r.ReservedAt DESC";
$query = $dbh->prepare($sql);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$cnt = 1;
if($query->rowCount() > 0){
    foreach($results as $row){
        echo "<tr>";
        echo "<td>".$cnt."</td>";
        echo "<td>".htmlentities($row->ReservationID)."</td>";
        echo "<td>".htmlentities($row->BookName)." (ID:".htmlentities($row->BookID).")</td>";
        echo "<td>".htmlentities($row->FullName)." (".htmlentities($row->StudentID).")</td>";
        echo "<td>".htmlentities($row->Status)."</td>";
        echo "<td>";
        if($row->Status === 'Pending'){
            echo "<a class='btn btn-success btn-sm' href='pending-reservations.php?action=accept&id=".$row->ReservationID."'>Accept</a> ";
            echo "<a class='btn btn-danger btn-sm' href='pending-reservations.php?action=deny&id=".$row->ReservationID."'>Deny</a>";
        } else {
            echo "<em>Completed</em>";
        }
        echo "</td>";
        echo "</tr>";
        $cnt++;
    }
} else {
    echo "<tr><td colspan='6' class='text-center'>No reservations found</td></tr>";
}
?>
        </tbody>
    </table>
</div>
<?php include('includes/footer.php'); ?>
</body>
</html>
