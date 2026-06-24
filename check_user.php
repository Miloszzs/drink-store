<?php

if (isset($_POST['username'], $_POST['password']) && !empty($_POST['username']) && !empty($_POST['password'])) {

    var_dump($_POST);
    include 'conn.php';
    $username = $_POST['username']; 
    $password = $_POST['password'];
    $aktivan = 1;

    $upit = $pdo->prepare("SELECT * FROM user WHERE username = :username AND passwordHash = :password AND isActive =:isActive");
    
    $upit->bindParam(':username', $username);
    $upit->bindParam(':password', $password);
    $upit->bindParam(':isActive', $aktivan);

    $upit->execute();

    $rezultat = $upit->fetch(PDO::FETCH_ASSOC); 

    if (!$rezultat) {
        header("Location:index.php?error=2");
        exit();
    } else {
        session_start();
        $_SESSION['userId'] = $rezultat['userId'];
        $_SESSION['imePrezime'] = $rezultat['imePrezime'];
        $_SESSION['ulogaId'] = $rezultat['ulogaId'];


        if ($_SESSION['ulogaId'] == 1) {
            header("Location:administrator.php");
            exit();
        }
        if ($_SESSION['ulogaId'] == 2) {
            header("Location:korisnik.php");
            exit();
        }

    }
} else {
    header("Location:index.php?error=1");
    exit();
}
