<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['login'])==0){   
    header('location:index.php');
    exit();
}

$sid = $_SESSION['stdid'];

if(isset($_GET['reserve'])){
    $bookid = intval($_GET['reserve']);

    // FIX: Correct reservation table name
    $check = $dbh->prepare("SELECT * FROM tblreservation 
                            WHERE BookID=:bookid 
                            AND StudentID=:sid 
                            AND (status='Pending' OR status='Accepted')");
    $check->bindParam(':bookid',$bookid,PDO::PARAM_INT);
    $check->bindParam(':sid',$sid,PDO::PARAM_INT);
    $check->execute();

    if($check->rowCount() > 0){
        $_SESSION['msg'] = "⚠️ You already reserved or accepted this book.";
    } else {
        $sql = $dbh->prepare("INSERT INTO tblreservation(StudentID,BookID,status)
                              VALUES(:sid,:bookid,'Pending')");
        $sql->bindParam(':sid',$sid,PDO::PARAM_INT);
        $sql->bindParam(':bookid',$bookid,PDO::PARAM_INT);
        $sql->execute();

        $_SESSION['msg'] = "✅ Book Reserved Successfully!";
    }

    header("location: books-available.php");
    exit();
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>Available Books</title>
<link href="assets/css/bootstrap.css" rel="stylesheet" />
<link href="assets/css/style.css" rel="stylesheet" />
</head>
<body>
<?php include('includes/header.php'); ?>
<div class="content-wrapper">
    <div class="container">
        <h3>Available Books</h3>

        <?php if($_SESSION['msg']) { echo "<div class='alert alert-info'>".$_SESSION['msg']."</div>"; unset($_SESSION['msg']); } ?>

        <div class="panel panel-default">
            <div class="panel-heading">
                Books List
            </div>
            <div class="panel-body">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Book Name</th>
                            <th>Category</th>
                            <th>Author</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

<?php
$sql = "SELECT tblbooks.*, tblcategory.CategoryName, tblauthors.AuthorName 
        FROM tblbooks 
        JOIN tblcategory ON tblcategory.id = tblbooks.CatId 
        JOIN tblauthors ON tblauthors.id = tblbooks.AuthorId";
$query = $dbh->prepare($sql);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$cnt = 1;

if($query->rowCount() > 0){
foreach($results as $result){
?>

<tr>
<td><?php echo htmlentities($cnt);?></td>
<td><?php echo htmlentities($result->BookName);?></td>
<td><?php echo htmlentities($result->CategoryName);?></td>
<td><?php echo htmlentities($result->AuthorName);?></td>
<td>
<a href="books-available.php?reserve=<?php echo htmlentities($result->id);?>" class="btn btn-info">
Reserve
</a>
</td>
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
