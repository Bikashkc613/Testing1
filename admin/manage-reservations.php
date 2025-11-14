<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0){   
    header('location:index.php');
    exit();
}

if(isset($_GET['accept'])){
    $rid = intval($_GET['accept']);
    // Fetch reservation
    $res = $dbh->prepare("SELECT * FROM reservations WHERE id=:rid");
    $res->bindParam(':rid',$rid,PDO::PARAM_INT);
    $res->execute();
    $r = $res->fetch(PDO::FETCH_OBJ);
    if($r){
        // Mark as accepted
        $upd = $dbh->prepare("UPDATE reservations SET status='Accepted' WHERE id=:rid");
        $upd->bindParam(':rid',$rid,PDO::PARAM_INT);
        $upd->execute();
        // Insert into issued table
        $ins = $dbh->prepare("INSERT INTO tblissuedbookdetails(BookId,StudentID,IssuesDate,ReturnStatus) VALUES(:bid,:sid,NOW(),0)");
        $ins->bindParam(':bid',$r->BookId,PDO::PARAM_INT);
        $ins->bindParam(':sid',$r->StudentId,PDO::PARAM_STR);
        $ins->execute();
    }
    header("Location: manage-reservations.php");
    exit();
}

if(isset($_GET['deny'])){
    $rid = intval($_GET['deny']);
    $upd = $dbh->prepare("UPDATE reservations SET status='Denied' WHERE id=:rid");
    $upd->bindParam(':rid',$rid,PDO::PARAM_INT);
    $upd->execute();
    header("Location: manage-reservations.php");
    exit();
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>Manage Reservations</title>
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
                <h4 class="header-line">Manage Reservations</h4>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">Reservation Requests</div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Book ID</th>
                                <th>Student ID</th>
                                <th>Status</th>
                                <th>Reserve Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
<?php 
$sql="SELECT * FROM reservations ORDER BY id DESC";
$query = $dbh->prepare($sql);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount()>0){
foreach($results as $result){ ?>
<tr>
    <td><?php echo htmlentities($cnt);?></td>
    <td><?php echo htmlentities($result->BookId);?></td>
    <td><?php echo htmlentities($result->StudentId);?></td>
    <td><?php echo htmlentities($result->status);?></td>
    <td><?php echo htmlentities($result->ReserveDate);?></td>
    <td>
        <?php if($result->status=='Pending'){ ?>
            <a href="manage-reservations.php?accept=<?php echo htmlentities($result->id);?>" class="btn btn-success btn-xs">Accept</a>
            <a href="manage-reservations.php?deny=<?php echo htmlentities($result->id);?>" class="btn btn-danger btn-xs">Deny</a>
        <?php } else { echo "-"; } ?>
    </td>
</tr>
<?php $cnt++; } } else { ?>
<tr><td colspan="6" class="text-center">No reservations found</td></tr>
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
