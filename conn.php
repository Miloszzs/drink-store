<?php
$server = "localhost";
$dbname = "baza_za_sajt";
$username = "root";
$password = "";

$pdo = new PDO(dsn: "mysql:host=$server; dbname=$dbname", username: $username, password: $password);
$pdo->setAttribute(attribute: PDO::ATTR_ERRMODE, value: PDO::ERRMODE_EXCEPTION);