<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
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
        <h3 class="page-title">Registered Users</h3>

        <div class="panel panel-default">
            <div class="panel-heading">Users List</div>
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
try {
    $sql = "SELECT * FROM tblstudents";
    $query = $dbh->prepare($sql);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    $cnt = 1;

    if($query->rowCount() > 0){
        foreach($results as $row){
            // Convert status to readable text if needed
            $statusText = ($row->Status == 1) ? 'Active' : (($row->Status == 0) ? 'Not Active' : htmlentities($row->Status));
            echo "<tr>";
            echo "<td>" . htmlentities($cnt) . "</td>";
            echo "<td>" . htmlentities($row->StudentId) . "</td>";
            echo "<td>" . htmlentities($row->FullName) . "</td>";
            echo "<td>" . htmlentities($row->EmailId) . "</td>";
            echo "<td>" . $statusText . "</td>";
            echo "</tr>";
            $cnt++;
        }
    } else {
        echo "<tr><td colspan='5' class='text-center'>No registered students found</td></tr>";
    }
} catch (Exception $e) {
    echo "<tr><td colspan='5' class='text-danger'>Error fetching students: ".htmlentities($e->getMessage())."</td></tr>";
}
?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
</body>
</html>
