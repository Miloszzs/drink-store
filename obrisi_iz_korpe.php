<?php

include 'conn.php';

$korpaId = $_GET['id'];

$sql = "DELETE FROM korpa WHERE korpaId = :korpaId";

$stmt = $pdo->prepare($sql);

$stmt->bindParam(':korpaId', $korpaId);

$stmt->execute();

header("Location:korpa.php");