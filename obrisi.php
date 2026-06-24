<?php
include 'conn.php';

$proizvodId = $_GET['proizvodId'];


$sql = "DELETE FROM `proizvod` WHERE `proizvodId` = :proizvodId";

$stmt = $pdo->prepare($sql);

$stmt->bindParam(':proizvodId', $proizvodId);

$stmt->execute();

header("Location:administrator.php");