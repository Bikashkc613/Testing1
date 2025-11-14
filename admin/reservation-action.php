<?php
session_start();
error_reporting(0);
include('../includes/config.php');

if(strlen($_SESSION['alogin'])==0){
    header('location:adminlogin.php');
    exit();
}

$id = intval($_GET['id']);
$action = $_GET['action'];

$status = ($action == "accept") ? "Accepted" : "Rejected";

$sql = $dbh->prepare("UPDATE tblreservation SET status=:st WHERE id=:id");
$sql->bindParam(':st',$status,PDO::PARAM_STR);
$sql->bindParam(':id',$id,PDO::PARAM_INT);
$sql->execute();

header("location: reservations.php");
?>
