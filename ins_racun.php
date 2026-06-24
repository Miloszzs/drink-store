<?php
include 'session_checker.php';
include 'conn.php';


$cena = $_POST["racun"] ;
$userId = $_POST["user"];

$stavke = $_POST["stavke"];


$sql = "INSERT INTO porudzbine (userId, ukupnaCena) 
                    VALUES (:userId, :cena)";

$stmt = $pdo->prepare($sql); 

$stmt->bindParam(':userId', $userId);
$stmt->bindParam(':cena', $cena);

$stmt->execute();

$porudzbinaId = $pdo->lastInsertId();


$stmtSt = $pdo->prepare("INSERT INTO stavka (porudzbinaId, proizvodId, kolicina) 
                         VALUES (:porudzbinaId, :proizvodId, :kolicina)");

foreach($stavke as $stavka){

    $stmtSt->bindParam(':porudzbinaId', $porudzbinaId);
    $stmtSt->bindParam(':proizvodId', $stavka['proizvodId']);
    $stmtSt->bindParam(':kolicina', $stavka['kolicina']);
    $stmtSt->execute();
}

$sql = "DELETE FROM korpa";

$stmt = $pdo->prepare($sql);
$stmt->execute();

header("Location:racun.php")

?>
