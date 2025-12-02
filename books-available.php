<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['login'])==0){   
    header('location:index.php');
    exit();
}

$sid = $_SESSION['stdid'];

// snippet to place near top of books-available.php after session and includes
if(isset($_GET['reserve'])){
    $bookid = intval($_GET['reserve']);
    $sid = intval($_SESSION['stdid']); // ensure session stdid present

    // Check if already reserved or accepted
    $check = $dbh->prepare("SELECT * FROM tblreservation WHERE BookID=:bookid AND StudentID=:sid AND (Status='Pending' OR Status='Accepted')");
    $check->bindParam(':bookid',$bookid,PDO::PARAM_INT);
    $check->bindParam(':sid',$sid,PDO::PARAM_INT);
    $check->execute();

    if($check->rowCount() > 0){
        $_SESSION['msg'] = "You already reserved or your reservation is accepted for this book.";
    } else {
        $ins = $dbh->prepare("INSERT INTO tblreservation (BookID, StudentID, Status) VALUES (:bookid, :sid, 'Pending')");
        $ins->bindParam(':bookid', $bookid, PDO::PARAM_INT);
        $ins->bindParam(':sid', $sid, PDO::PARAM_INT);
        if($ins->execute()){
            $_SESSION['msg'] = "Book reserved successfully. Waiting for admin approval.";
        } else {
            $_SESSION['msg'] = "Could not reserve book. Try again.";
        }
    }
    header("Location: books-available.php");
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
