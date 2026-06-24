<?php
include 'conn.php';

$userId = $_GET['userId'];
$status =  $_GET['status'];

$upit = "UPDATE user SET isActive = :isActive WHERE userId = :userId";
 
$stmt = $pdo->prepare($upit);

$stmt->bindParam(':userId', $userId);
$stmt->bindParam(':isActive', $status);

$stmt->execute();

header("Location:administrator.php");
