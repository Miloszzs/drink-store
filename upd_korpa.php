<?php
include 'conn.php';
$korpaId = $_POST['korpaId'];
$kolicina = $_POST['kolicina'];

$sql = "UPDATE korpa SET kolicina = :kolicina WHERE korpaId = :korpaId";

$stmt = $pdo->prepare($sql);

$stmt->bindParam(':kolicina', $kolicina);
$stmt->bindParam(':korpaId', $korpaId);

$stmt->execute();

header("Location:korpa.php");