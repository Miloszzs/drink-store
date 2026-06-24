<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registracija</title>
    <link rel="stylesheet" href="registracijaStyle.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>

<body>
    <div class="register-container">
        <h1>Registracija korisnika</h1>
    
        <form action="ins_registracija.php" method="POST">
            <div class="form-group">
                <label for="imePrezime">Ime i prezime:</label>
                <input type="text" name="imePrezime" id="imePrezime" required>
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="passwordHash" id="passwordHash" required>
            </div>
            <div>
                <input type="submit" value="Registruj se">
            </div>
        </form>
    </div>
  
</body>

</html>