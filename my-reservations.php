<?php
session_start();
include('includes/config.php');
if(strlen($_SESSION['login'])==0){
    header('location:index.php');
    exit();
}
$sid = intval($_SESSION['stdid']);
$sql = "SELECT r.ReservationID, r.BookID, r.Status, r.ReservedAt, b.BookName
        FROM tblreservation r
        LEFT JOIN tblbooks b ON b.id = r.BookID
        WHERE r.StudentID = :sid ORDER BY r.ReservedAt DESC";
$query = $dbh->prepare($sql);
$query->bindParam(':sid',$sid,PDO::PARAM_INT);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html><head><title>My Reservations</title></head><body>
<?php include('includes/header.php'); ?>
<div class="container">
<h3>My Reservations</h3>
<table class="table">
<thead><tr><th>#</th><th>Book</th><th>Status</th><th>Reserved At</th></tr></thead>
<tbody>
<?php
if($query->rowCount()>0){
    $cnt=1;
    foreach($results as $r){
        echo "<tr><td>".$cnt."</td>";
        echo "<td>".htmlentities($r->BookName)."</td>";
        echo "<td>".htmlentities($r->Status)."</td>";
        echo "<td>".htmlentities($r->ReservedAt)."</td></tr>";
        $cnt++;
    }
} else {
    echo "<tr><td colspan='4' class='text-center'>No reservations</td></tr>";
}
?>
</tbody></table>
</div>
<?php include('includes/footer.php'); ?>
</body></html>
