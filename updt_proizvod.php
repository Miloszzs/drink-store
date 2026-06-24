<?php
include 'conn.php';

$proizvodId = $_POST["proizvodId"];
$naziv = $_POST["naziv"];
$tipId = $_POST["tipId"];
$vrstaId = $_POST["vrstaId"];
$cena = $_POST["cena"];

$sql = "UPDATE `proizvod` SET `tipId` = :tipId, `vrstaId` = :vrstaId, `naziv` = :naziv, `cena` = :cena 
        WHERE `proizvodId` = :proizvodId";

$stmt = $pdo->prepare($sql);

$stmt->bindParam(':tipId', $tipId);
$stmt->bindParam(':vrstaId', $vrstaId);
$stmt->bindParam(':naziv', $naziv);
$stmt->bindParam(':cena', $cena);
$stmt->bindParam(':proizvodId', $proizvodId);

$stmt->execute();

header("Location:administrator.php");
