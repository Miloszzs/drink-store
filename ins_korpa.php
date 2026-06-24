<?php
include 'session_checker.php';
include 'conn.php';

$userId = $_POST["userId"];
$proizvodId = $_POST["proizvodId"];
$kolicina = $_POST["kolicina"];

$sql = "INSERT INTO korpa (proizvodId, userId, kolicina) 
                    VALUES (:proizvodId, :userId, :kolicina)";

$stmt = $pdo->prepare($sql); 

$stmt->bindParam(':proizvodId', $proizvodId);
$stmt->bindParam(':userId', $userId);
$stmt->bindParam(':kolicina', $kolicina);

$stmt->execute();

header("Location:korisnik.php?msg=uspesno");