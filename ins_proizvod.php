<?php
include 'conn.php';

$naziv = $_POST["naziv"];
$tipId = $_POST["tip"];
$vrstaId = $_POST["vrsta"];
$cena = $_POST["cena"];

$sql = "INSERT INTO proizvod (tipId, vrstaId, naziv, cena)
                    VALUES (:tipId, :vrstaId, :naziv, :cena)";
$stmt = $pdo->prepare($sql);

$stmt->bindParam(':tipId', $tipId);
$stmt->bindParam(':vrstaId', $vrstaId);
$stmt->bindParam(':naziv', $naziv);
$stmt->bindParam(':cena', $cena);

$stmt->execute();

header("Location:administrator.php");