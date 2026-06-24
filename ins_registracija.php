<?php
include 'conn.php';

$imePrezime = $_POST['imePrezime'];
$username = $_POST['username'];
$passwordHash = $_POST['passwordHash'];

$ulogaId = 2;
$isActive = 0;

$sql = "INSERT INTO user (imePrezime,ulogaId, username, passwordHash,isActive) 
                VALUES (:imePrezime,:ulogaId, :username, :passwordHash,:isActive)";

$stmt = $pdo->prepare($sql); 

$stmt->bindParam(':imePrezime', $imePrezime);
$stmt->bindParam(':ulogaId', $ulogaId);
$stmt->bindParam(':username', $username);
$stmt->bindParam(':passwordHash', $passwordHash);
$stmt->bindParam(':isActive', $isActive);

$stmt->execute();

header("Location:index.php?registracija=1");