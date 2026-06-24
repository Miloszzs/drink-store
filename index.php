<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Prijava</title>
    <link rel="stylesheet" href="indexStyle.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>

<body>

    <?php
    $msg = "";
    if (isset($_GET['registracija'])) {
        if ($_GET['registracija'] == 1) {
            $msg = "Vas nalog je registrovan, ceka se potvrda administratora";
        }
    }

    $greska = "";
    if (isset($_GET['error'])) {
        if ($_GET['error'] == 1) {
            $greska = "Molimo unesite sve podatke";
        }
        if ($_GET['error'] == 2) {
            $greska = "Uneta lozinka je netacna ili jos uvek cekate potvrdu";
        }}
    ?>

    <div class="login-container">
        <h2>Prijava korisnika</h2>
        <?php if (!empty($msg)) echo "<div class='success'>$msg</div>"; ?>
        <?php if (!empty($greska)) echo "<div class='error'>$greska</div>"; ?>

    <form action="check_user.php" method="post">
        
        <div>
            <label for="username">Korisničko ime:</label>
            <input type="text" id="username" name="username">
        </div>
        <div>
            <label for="password">Lozinka:</label>
            <input type="password" id="password" name="password">
        </div>
        
        <div>
            <button type="submit" name="login">Prijavi se</button>
    </div>
        <div>
            <button type="button" onclick="window.location.href='registracija.php'">Registruj se</button>
        </div>

    </form>
    </div>
    </body>
</html>